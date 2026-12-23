<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\UniqueConstraintViolationException;

class PageSectionItemController extends Controller
{
    public static function rows(int $sectionId, ?string $locale = null, bool $publishedOnly = false)
    {
        return self::rowsForSections([$sectionId], $locale, $publishedOnly)->get($sectionId, collect());
    }

    public static function rowsForSections(array $sectionIds, ?string $locale = null, bool $publishedOnly = false)
    {
        if ($sectionIds === []) return collect();

        $query = DB::table('cms_page_section_items as items')
            ->leftJoin('media_assets as media', 'media.id', '=', 'items.image_id')
            ->whereIn('items.section_id', $sectionIds)
            ->orderBy('items.section_id')->orderBy('items.sort_order');
        if ($publishedOnly) $query->where('items.status', 'published');
        $items = $query->addSelect('items.*', 'media.path as media_path')->get();
        if ($items->isEmpty()) return collect();

        $custom = $items->filter(fn ($item) => ! $item->activity_id && ! $item->target_market_id);
        $translations = $custom->isEmpty() ? collect() : DB::table('cms_page_section_item_translations')
            ->whereIn('item_id', $custom->pluck('id'))->when($locale, fn ($q) => $q->where('locale', $locale))->get()->groupBy('item_id');

        $activities = self::canonicalRows($items->pluck('activity_id')->filter()->unique()->values(), 'cms_activities', 'cms_activity_translations', 'activity_id', $locale, $publishedOnly);
        $markets = self::canonicalRows($items->pluck('target_market_id')->filter()->unique()->values(), 'cms_target_markets', 'cms_target_market_translations', 'target_market_id', $locale, $publishedOnly);

        return $items->map(function ($item) use ($locale, $translations, $activities, $markets, $publishedOnly) {
            $source = $item->activity_id ? $activities->get($item->activity_id) : ($item->target_market_id ? $markets->get($item->target_market_id) : null);
            if (($item->activity_id || $item->target_market_id) && ! $source) return null;
            $item->image_url = $item->media_path ? '/storage/media/'.$item->media_path : ($item->fallback_image ?: null);
            unset($item->media_path);
            if ($source) {
                $item->image_url = $source->image_url ?: $item->image_url;
                if ($locale) {
                    $item->eyebrow = $source->eyebrow ?? null;
                    $item->title = $source->title ?? null;
                    $item->body = $source->description ?? $source->summary ?? null;
                } else {
                    $item->translations = $source->translations;
                    $item->source_type = $item->activity_id ? 'activity' : 'market';
                    $item->source_id = $item->activity_id ?: $item->target_market_id;
                }
            } elseif ($locale) {
                $translation = $translations->get($item->id, collect())->first();
                $item->eyebrow = $translation?->eyebrow;
                $item->title = $translation?->title;
                $item->body = $translation?->body;
            } else {
                $item->translations = $translations->get($item->id, collect());
            }
            return $item;
        })->filter()->groupBy('section_id');
    }

    private static function canonicalRows($ids, string $table, string $translationTable, string $foreign, ?string $locale, bool $publishedOnly)
    {
        if ($ids->isEmpty()) return collect();
        $records = DB::table($table)->whereIn('id', $ids)->when($publishedOnly, fn ($q) => $q->where('status', 'published'))->get()->keyBy('id');
        $media = DB::table('media_assets')->whereIn('id', $records->pluck('image_id')->filter())->pluck('path', 'id');
        $translations = DB::table($translationTable)->whereIn($foreign, $ids)->when($locale, fn ($q) => $q->where('locale', $locale))->get()->groupBy($foreign);
        foreach ($records as $record) {
            $record->translations = $translations->get($record->id, collect());
            $translation = $record->translations->firstWhere('locale', $locale) ?? $record->translations->firstWhere('locale', 'en') ?? $record->translations->first();
            $record->title = $translation?->title;
            $record->summary = $translation?->summary;
            $record->description = $translation?->description;
            $record->eyebrow = $translation?->eyebrow ?? null;
            $record->image_url = $media->has($record->image_id) ? '/storage/media/'.$media->get($record->image_id) : ($record->fallback_image ?: null);
        }
        return $records;
    }

    public function index(int $page, int $section) { $this->sectionForPage($page, $section); return response()->json(['data' => self::rows($section)]); }
    public function store(Request $request, int $page, int $section) { $this->sectionForPage($page, $section); return $this->save($request, $section); }
    public function update(Request $request, int $page, int $section, int $id) { $this->sectionForPage($page, $section); abort_unless(DB::table('cms_page_section_items')->where('id', $id)->where('section_id', $section)->exists(), 404); return $this->save($request, $section, $id); }

    private function save(Request $request, int $section, ?int $id = null)
    {
        $sectionKey = DB::table('cms_page_sections as sections')
            ->join('cms_pages as pages', 'pages.id', '=', 'sections.page_id')
            ->where('sections.id', $section)->where('pages.key', 'home')->value('sections.section_key');
        $rules = ['activity_id'=>'nullable|exists:cms_activities,id','target_market_id'=>'nullable|exists:cms_target_markets,id','image_id'=>'nullable|exists:media_assets,id','fallback_image'=>'nullable|string|max:500','status'=>'required|in:draft,published','client_key'=>$id === null ? 'required|string|max:64' : 'nullable|string|max:64','sort_order'=>'required|integer|min:0|max:10000','translations'=>'sometimes|required|array','translations.en.title'=>'required_with:translations|string|max:500','translations.fa.title'=>'required_with:translations|string|max:500','translations.ru.title'=>'required_with:translations|string|max:500','translations.*.eyebrow'=>'nullable|string|max:240','translations.*.body'=>'nullable|string|max:10000'];
        $data = $request->validate($rules);
        if ($sectionKey === 'section-1') { abort_if(empty($data['activity_id']), 422, 'برای این بخش یک فعالیت اصلی انتخاب کنید.'); abort_if(!empty($data['target_market_id']), 422); }
        elseif ($sectionKey === 'section-5') { abort_if(empty($data['target_market_id']), 422, 'برای این بخش یک بازار اصلی انتخاب کنید.'); abort_if(!empty($data['activity_id']), 422); }
        else { abort_if(!empty($data['activity_id']) || !empty($data['target_market_id']), 422); abort_unless(isset($data['translations']), 422, 'ترجمه‌های آیتم الزامی است.'); }
        $linked = !empty($data['activity_id']) || !empty($data['target_market_id']);
        $canonical = [];
        foreach (['en','fa','ru'] as $locale) { $translation=$data['translations'][$locale]??[]; $canonical[$locale]=array_map(fn($v)=>trim(preg_replace('/\s+/u',' ',mb_strtolower((string)($v??'')))),[$translation['eyebrow']??'',$translation['title']??'',$translation['body']??'']); }
        $contentHash = $linked ? null : hash('sha256', json_encode($canonical, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        if ($id === null && isset($data['client_key'])) { $existing=DB::table('cms_page_section_items')->where('client_key',$data['client_key'])->first(); if($existing){abort_unless((int)$existing->section_id===$section,409);$id=(int)$existing->id;} }
        if (!$linked) { $duplicate=DB::table('cms_page_section_items')->where('section_id',$section)->where('content_hash',$contentHash)->when($id,fn($q)=>$q->where('id','!=',$id))->exists(); abort_if($duplicate,422,'این محتوا قبلاً در همین بخش ثبت شده است.'); }
        $created=$id===null;
        try {
            DB::transaction(function() use (&$id,&$created,$section,$data,$contentHash,$linked):void {
                $values=['section_id'=>$section,'activity_id'=>$data['activity_id']??null,'target_market_id'=>$data['target_market_id']??null,'image_id'=>$linked?null:($data['image_id']??null),'fallback_image'=>$linked?null:($data['fallback_image']??null),'content_hash'=>$contentHash,'status'=>$data['status'],'sort_order'=>$data['sort_order'],'updated_at'=>now()];
                if(isset($data['client_key']))$values['client_key']=$data['client_key'];
                if($id!==null){abort_unless(DB::table('cms_page_section_items')->where('id',$id)->where('section_id',$section)->exists(),404);DB::table('cms_page_section_items')->where('id',$id)->update($values);} else {$values['created_at']=now();$id=DB::table('cms_page_section_items')->insertGetId($values);}
                if($linked) DB::table('cms_page_section_item_translations')->where('item_id',$id)->delete(); else foreach(['en','fa','ru'] as $locale){$t=$data['translations'][$locale];DB::table('cms_page_section_item_translations')->updateOrInsert(['item_id'=>$id,'locale'=>$locale],['eyebrow'=>$t['eyebrow']??null,'title'=>$t['title'],'body'=>$t['body']??null]);}
            });
        } catch(UniqueConstraintViolationException $exception) { abort(422,'این فعالیت یا بازار قبلاً در همین بخش ثبت شده است.'); }
        return response()->json(['id'=>$id],$created?201:200);
    }
    public function destroy(int $page,int $section,int $id){$this->sectionForPage($page,$section);$deleted=DB::table('cms_page_section_items')->where('id',$id)->where('section_id',$section)->delete();abort_unless($deleted===1,404);return response()->noContent();}
    private function sectionForPage(int $page, int $section): void
    {
        $key = DB::table('cms_page_sections')->where('id', $section)->where('page_id', $page)->value('section_key');
        abort_if($key === null, 404);
        \App\Support\SharedPageSections::checkWrite($page, $key);
    }
}
