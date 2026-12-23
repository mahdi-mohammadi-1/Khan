<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->char('content_hash', 64)->nullable();
            $table->unique(['section_id', 'content_hash']);
        });

        $seen = [];
        DB::table('cms_page_section_items')->orderBy('id')->each(function ($item) use (&$seen): void {
            $translations = DB::table('cms_page_section_item_translations')
                ->where('item_id', $item->id)->get()->keyBy('locale');
            if (! $translations->has('en') || ! $translations->has('fa') || ! $translations->has('ru')) {
                return;
            }

            $content = [];
            foreach (['en', 'fa', 'ru'] as $locale) {
                $translation = $translations->get($locale);
                $content[$locale] = array_map(
                    fn ($value) => trim(preg_replace('/\s+/u', ' ', mb_strtolower((string) $value))),
                    [$translation->eyebrow, $translation->title, $translation->body],
                );
            }
            $hash = hash('sha256', json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $seenKey = $item->section_id.':'.$hash;
            if (isset($seen[$seenKey])) {
                return;
            }
            $seen[$seenKey] = true;
            DB::table('cms_page_section_items')->where('id', $item->id)->update(['content_hash' => $hash]);
        });
    }

    public function down(): void
    {
        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->dropUnique(['section_id', 'content_hash']);
            $table->dropColumn('content_hash');
        });
    }
};
