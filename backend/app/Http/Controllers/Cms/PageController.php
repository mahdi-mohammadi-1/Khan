<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PageRequest;
use App\Models\Cms\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function publicShow(Request $request, string $key)
    {
        $locale = in_array($request->get('locale'), ['en', 'fa', 'ru'], true) ? $request->get('locale') : 'en';
        $page = Page::with([
            'translations',
            'heroSlides' => fn ($query) => $query->where('status', 'published')
                ->where(fn ($nested) => $nested->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($nested) => $nested->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
                ->orderBy('sort_order'),
            'heroSlides.translations',
        ])->where('key', $key)->where('status', 'published')->firstOrFail();

        $translation = $page->translations->firstWhere('locale', $locale) ?? $page->translations->firstWhere('locale', 'en');
        $sections = DB::table('cms_page_sections as sections')
            ->join('cms_page_section_translations as translations', 'translations.section_id', '=', 'sections.id')
            ->leftJoin('media_assets as image', 'image.id', '=', 'sections.image_id')
            ->leftJoin('media_assets as mobile_image', 'mobile_image.id', '=', 'sections.mobile_image_id')
            ->where('sections.page_id', $page->id)
            ->whereNotIn('sections.section_key', \App\Support\SharedPageSections::keys($key))
            ->where('sections.is_active', 1)
            ->where('translations.locale', $locale)
            ->orderBy('sections.sort_order')
            ->get([
                'sections.id', 'sections.section_key', 'sections.sort_order', 'sections.fallback_image',
                'image.path as image_path', 'mobile_image.path as mobile_image_path',
                'translations.eyebrow', 'translations.heading', 'translations.body',
            ]);
        $itemsBySection = PageSectionItemController::rowsForSections($sections->pluck('id')->all(), $locale, true);
        $sections = $sections->map(function ($section) use ($itemsBySection) {
            $section->image_url = $section->image_path ? '/storage/media/'.$section->image_path : null;
            $section->mobile_image_url = $section->mobile_image_path ? '/storage/media/'.$section->mobile_image_path : null;
            unset($section->image_path, $section->mobile_image_path);
            $section->items = $itemsBySection->get($section->id, collect());

            return $section;
        });

        $heroMediaIds = $page->heroSlides->flatMap(fn ($hero) => [$hero->desktop_image_id, $hero->mobile_image_id])->filter()->unique();
        $heroMedia = $heroMediaIds->isEmpty()
            ? collect()
            : DB::table('media_assets')->whereIn('id', $heroMediaIds)->pluck('path', 'id');
        $heroes = $page->heroSlides->values()->map(function ($hero) use ($locale, $heroMedia) {
            $text = $hero->translations->firstWhere('locale', $locale) ?? $hero->translations->firstWhere('locale', 'en');
            $desktopPath = $heroMedia->get($hero->desktop_image_id);
            $mobilePath = $heroMedia->get($hero->mobile_image_id);

            return [
                'id' => $hero->id,
                'desktopImageId' => $hero->desktop_image_id,
                'desktopImageUrl' => $desktopPath ? '/storage/media/'.$desktopPath : null,
                'mobileImageId' => $hero->mobile_image_id,
                'mobileImageUrl' => $mobilePath ? '/storage/media/'.$mobilePath : null,
                'eyebrow' => $text?->eyebrow,
                'title' => $text?->title,
                'description' => $text?->description,
            ];
        });

        return response()->json(['data' => [
            'key' => $page->key,
            'slug' => $page->slug,
            'title' => $translation?->title,
            'intro' => $translation?->intro,
            'seoTitle' => $translation?->seo_title,
            'seoDescription' => $translation?->seo_description,
            'sections' => $sections,
            'heroes' => $heroes,
        ]]);
    }

    public function index()
    {
        return response()->json(['data' => Page::with('translations')->orderBy('sort_order')->get()]);
    }

    public function store(PageRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $page = Page::create($request->safe()->except('translations'));
            $this->sync($page, $request);

            return response()->json(['data' => $page->load('translations')], 201);
        });
    }

    public function update(PageRequest $request, Page $page)
    {
        return DB::transaction(function () use ($request, $page) {
            $page->update($request->safe()->except('translations'));
            $this->sync($page, $request);

            return response()->json(['data' => $page->fresh()->load('translations')]);
        });
    }

    private function sync(Page $page, PageRequest $request): void
    {
        foreach (['en', 'fa', 'ru'] as $locale) {
            $page->translations()->updateOrCreate(['locale' => $locale], $request->input("translations.$locale"));
        }
    }
}
