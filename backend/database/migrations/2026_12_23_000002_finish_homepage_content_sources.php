<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pageId = DB::table('cms_pages')->where('key', 'home')->value('id');
        if (! $pageId) {
            return;
        }

        $cta = DB::table('cms_page_sections')->where('page_id', $pageId)->where('section_key', 'home-cta')->first();
        if (! $cta) {
            $ctaId = DB::table('cms_page_sections')->insertGetId([
                'page_id' => $pageId, 'section_key' => 'home-cta', 'sort_order' => 8,
                'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $translations = [
                'en' => ['Business enquiry', 'Start with a clear description of the goods you need', 'Share specifications, quantity, preferred origin or destination and target timing for an initial review.'],
                'fa' => ['درخواست تجاری', 'درخواست خود را روشن و کامل ثبت کنید', 'مشخصات، مقدار، مبدأ یا مقصد ترجیحی و زمان موردنظر را برای بررسی اولیه بفرستید.'],
                'ru' => ['Деловой запрос', 'Опишите, какие товары вам нужны', 'Укажите характеристики, количество, направление и желаемые сроки для первичной оценки.'],
            ];
            foreach ($translations as $locale => [$eyebrow, $heading, $body]) {
                DB::table('cms_page_section_translations')->insert([
                    'section_id' => $ctaId, 'locale' => $locale,
                    'eyebrow' => $eyebrow, 'heading' => $heading, 'body' => $body,
                ]);
            }
        }

        $sectionImages = [
            'section-3' => '/images/react-pages/home-08-3049cd25.jpg',
            'section-4' => '/images/react-pages/home-09-f7c36102.jpg',
            'section-5' => '/images/react-pages/home-10-ccc1032e.jpg',
        ];
        foreach ($sectionImages as $key => $path) {
            DB::table('cms_page_sections')->where('page_id', $pageId)->where('section_key', $key)->whereNull('fallback_image')->update(['fallback_image' => $path]);
        }

        $itemImages = [
            'section-1' => [
                '/images/react-pages/home-01-4266b0f5.jpg', '/images/react-pages/home-02-ab808a57.jpg', '/images/react-pages/home-03-6b3a56ba.jpg',
            ],
            'section-2' => [
                '/images/react-pages/home-04-88d5abfe.webp', '/images/react-pages/home-05-22a347fd.webp',
                '/images/react-pages/home-06-635330a3.webp', '/images/react-pages/home-07-30087e10.webp',
            ],
            'section-5' => [
                '/images/react-pages/home-11-be05e6b8.png', '/images/react-pages/home-12-13442e78.png',
                '/images/react-pages/home-13-3f367112.png', '/images/react-pages/home-14-3ad66874.png',
                '/images/react-pages/home-15-9670736d.png', '/images/react-pages/home-16-bfee6ce3.png',
                '/images/react-pages/home-17-17b79534.png',
            ],
        ];
        foreach ($itemImages as $key => $paths) {
            $sectionId = DB::table('cms_page_sections')->where('page_id', $pageId)->where('section_key', $key)->value('id');
            if (! $sectionId) {
                continue;
            }
            foreach ($paths as $index => $path) {
                DB::table('cms_page_section_items')->where('section_id', $sectionId)->where('sort_order', $index)->whereNull('fallback_image')->update(['fallback_image' => $path]);
            }
        }
    }

    public function down(): void
    {
        // Keep editable homepage content when rolling back application code.
    }
};
