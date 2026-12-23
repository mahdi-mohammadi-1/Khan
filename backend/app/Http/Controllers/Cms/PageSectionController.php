<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Support\SharedPageSections;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PageSectionController extends Controller
{
    public function index(int $page)
    {
        $this->pageExists($page);

        $sections = DB::table('cms_page_sections')->where('page_id', $page)
            ->whereNotIn('section_key', SharedPageSections::keys((string) DB::table('cms_pages')->where('id', $page)->value('key')))
            ->orderBy('sort_order')->get();
        $sectionIds = $sections->pluck('id')->all();
        $translations = $sectionIds === []
            ? collect()
            : DB::table('cms_page_section_translations')->whereIn('section_id', $sectionIds)->get()->groupBy('section_id');
        $items = PageSectionItemController::rowsForSections($sectionIds);
        $sections->each(function ($section) use ($translations, $items): void {
            $section->translations = $translations->get($section->id, collect());
            $section->items = $items->get($section->id, collect());
        });

        return response()->json(['data' => $sections]);
    }

    public function store(Request $request, int $page)
    {
        $this->pageExists($page);

        return $this->save($request, $page);
    }

    public function update(Request $request, int $page, int $id)
    {
        $this->pageExists($page);
        $this->sectionExists($page, $id);

        return $this->save($request, $page, $id);
    }

    private function save(Request $request, int $page, ?int $id = null)
    {
        $data = $request->validate([
            'section_key' => [
                'required', 'alpha_dash', 'max:80',
                Rule::unique('cms_page_sections', 'section_key')->where('page_id', $page)->ignore($id),
            ],
            'sort_order' => 'required|integer|min:0|max:10000',
            'is_active' => 'required|boolean',
            'image_id' => 'nullable|exists:media_assets,id',
            'mobile_image_id' => 'nullable|exists:media_assets,id',
            'fallback_image' => 'nullable|string|max:500',
            'translations' => 'required|array',
            'translations.en' => 'required|array',
            'translations.fa' => 'required|array',
            'translations.ru' => 'required|array',
            'translations.*.eyebrow' => 'nullable|string|max:240',
            'translations.*.heading' => 'nullable|string|max:500',
            'translations.*.body' => 'nullable|string|max:10000',
        ]);

        SharedPageSections::checkWrite($page, $data['section_key']);
        $id = DB::transaction(function () use ($page, $id, $data): int {
            $values = [
                'page_id' => $page,
                'section_key' => $data['section_key'],
                'image_id' => $data['image_id'] ?? null,
                'mobile_image_id' => $data['mobile_image_id'] ?? null,
                'fallback_image' => $data['fallback_image'] ?? null,
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
                'updated_at' => now(),
            ];

            if ($id) {
                $this->sectionExists($page, $id);
                DB::table('cms_page_sections')->where('id', $id)->where('page_id', $page)->update($values);
            } else {
                $values['created_at'] = now();
                $id = DB::table('cms_page_sections')->insertGetId($values);
            }

            foreach (['en', 'fa', 'ru'] as $locale) {
                $translation = $data['translations'][$locale];
                DB::table('cms_page_section_translations')->updateOrInsert(
                    ['section_id' => $id, 'locale' => $locale],
                    [
                        'eyebrow' => $translation['eyebrow'] ?? null,
                        'heading' => $translation['heading'] ?? null,
                        'body' => $translation['body'] ?? null,
                    ],
                );
            }

            return $id;
        });

        return response()->json(['id' => $id], $request->isMethod('post') ? 201 : 200);
    }

    public function destroy(int $page, int $id)
    {
        $this->pageExists($page);
        $this->sectionExists($page, $id);
        DB::table('cms_page_sections')->where('id', $id)->where('page_id', $page)->delete();

        return response()->noContent();
    }

    private function pageExists(int $page): void
    {
        abort_unless(DB::table('cms_pages')->where('id', $page)->exists(), 404);
    }

    private function sectionExists(int $page, int $section): void
    {
        abort_unless(DB::table('cms_page_sections')->where('id', $section)->where('page_id', $page)->exists(), 404);
    }
}
