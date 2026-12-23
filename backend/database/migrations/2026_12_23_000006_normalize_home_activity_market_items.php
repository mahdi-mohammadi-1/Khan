<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $canonical = [
        'section-1' => [
            'table' => 'cms_activities', 'translations' => 'cms_activity_translations', 'foreign' => 'activity_id',
            'items' => [
                'import' => ['Import of goods', 'واردات کالا', 'Импорт товаров'],
                'export' => ['Export of products', 'صادرات محصولات', 'Экспорт продукции'],
                'international-sourcing' => ['International sourcing', 'تأمین بین‌المللی', 'Международные закупки'],
            ],
        ],
        'section-5' => [
            'table' => 'cms_target_markets', 'translations' => 'cms_target_market_translations', 'foreign' => 'target_market_id',
            'items' => [
                'afghanistan' => ['Afghanistan', 'افغانستان', 'Афганистан'],
                'united-arab-emirates' => ['United Arab Emirates', 'امارات متحدهٔ عربی', 'Объединенные Арабские Эмираты'],
                'turkiye' => ['Türkiye', 'ترکیه', 'Турция'],
                'china' => ['China', 'چین', 'Китай'],
                'uzbekistan' => ['Uzbekistan', 'ازبکستان', 'Узбекистан'],
                'pakistan' => ['Pakistan', 'پاکستان', 'Пакистан'],
                'india' => ['India', 'هند', 'Индия'],
            ],
        ],
    ];

    public function up(): void
    {
        Schema::table('cms_activities', function (Blueprint $table): void {
            $table->string('fallback_image', 500)->nullable();
        });
        Schema::table('cms_activity_translations', function (Blueprint $table): void {
            $table->string('eyebrow', 240)->nullable();
        });
        Schema::table('cms_target_markets', function (Blueprint $table): void {
            $table->string('fallback_image', 500)->nullable();
        });
        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->foreignId('activity_id')->nullable()->constrained('cms_activities')->restrictOnDelete();
            $table->foreignId('target_market_id')->nullable()->constrained('cms_target_markets')->restrictOnDelete();
            $table->unique(['section_id', 'activity_id']);
            $table->unique(['section_id', 'target_market_id']);
        });

        foreach ($this->canonical as $sectionKey => $config) {
            $sectionId = DB::table('cms_page_sections')
                ->where('section_key', $sectionKey)
                ->whereIn('page_id', DB::table('cms_pages')->select('id')->where('key', 'home'))
                ->value('id');
            if (! $sectionId) {
                continue;
            }

            foreach (DB::table('cms_page_section_items')->where('section_id', $sectionId)->orderBy('sort_order')->get() as $item) {
                $itemTranslations = DB::table('cms_page_section_item_translations')->where('item_id', $item->id)->get()->keyBy('locale');
                $titles = [];
                foreach (['en', 'fa', 'ru'] as $locale) {
                    $titles[$locale] = $itemTranslations->get($locale)?->title ?? '';
                }
                $slug = $this->findKey($config['items'], $titles);
                if (! $slug) {
                    continue;
                }

                $record = DB::table($config['table'])->where('slug', $slug)->first();
                if (! $record) {
                    $record = DB::table($config['translations'].' as translations')
                        ->join($config['table'].' as records', 'records.id', '=', 'translations.'.$config['foreign'])
                        ->where(function ($query) use ($titles): void {
                            foreach (['en', 'fa', 'ru'] as $locale) {
                                if ($titles[$locale] !== '') {
                                    $query->orWhere(fn ($nested) => $nested->where('translations.locale', $locale)->where('translations.title', $titles[$locale]));
                                }
                            }
                        })->select('records.*')->orderBy('records.id')->first();
                }

                if (! $record) {
                    $recordId = DB::table($config['table'])->insertGetId([
                        'slug' => $slug,
                        'image_id' => $item->image_id,
                        'fallback_image' => $item->fallback_image,
                        'status' => $item->status,
                        'sort_order' => $item->sort_order,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => now(),
                    ]);
                    foreach (['en', 'fa', 'ru'] as $locale) {
                        $source = $itemTranslations->get($locale);
                        $values = [
                            'title' => $titles[$locale],
                            'summary' => $sectionKey === 'section-1' ? ($source?->eyebrow ?: null) : null,
                            'description' => $source?->body,
                        ];
                        if ($sectionKey === 'section-1') {
                            $values['eyebrow'] = $source?->eyebrow;
                        }
                        DB::table($config['translations'])->insert([$config['foreign'] => $recordId, 'locale' => $locale] + $values);
                    }
                } else {
                    $recordId = (int) $record->id;
                    DB::table($config['table'])->where('id', $recordId)->whereNull('image_id')->update(['image_id' => $item->image_id]);
                    DB::table($config['table'])->where('id', $recordId)->whereNull('fallback_image')->update(['fallback_image' => $item->fallback_image]);
                    foreach (['en', 'fa', 'ru'] as $locale) {
                        $translation = DB::table($config['translations'])->where($config['foreign'], $recordId)->where('locale', $locale)->first();
                        if (! $translation) {
                            $source = $itemTranslations->get($locale);
                            $values = [
                                'title' => $titles[$locale],
                                'summary' => $sectionKey === 'section-1' ? ($source?->eyebrow ?: null) : null,
                                'description' => $source?->body,
                            ];
                            if ($sectionKey === 'section-1') {
                                $values['eyebrow'] = $source?->eyebrow;
                            }
                            DB::table($config['translations'])->insert([$config['foreign'] => $recordId, 'locale' => $locale] + $values);
                        } elseif ($sectionKey === 'section-1' && ! $translation->eyebrow) {
                            DB::table($config['translations'])->where('id', $translation->id)->update(['eyebrow' => $itemTranslations->get($locale)?->eyebrow]);
                        }
                    }
                }

                $alreadyPlaced = DB::table('cms_page_section_items')
                    ->where('section_id', $sectionId)
                    ->where($config['foreign'], $recordId)
                    ->where('id', '!=', $item->id)->exists();
                if ($alreadyPlaced) {
                    DB::table('cms_page_section_item_translations')->where('item_id', $item->id)->delete();
                    DB::table('cms_page_section_items')->where('id', $item->id)->delete();
                    continue;
                }

                DB::table('cms_page_section_items')->where('id', $item->id)->update([
                    $config['foreign'] => $recordId,
                    'image_id' => null,
                    'fallback_image' => null,
                    'content_hash' => null,
                    'updated_at' => now(),
                ]);
                DB::table('cms_page_section_item_translations')->where('item_id', $item->id)->delete();
            }
        }
    }

    private function findKey(array $items, array $titles): ?string
    {
        foreach ($items as $slug => $knownTitles) {
            foreach (['en', 'fa', 'ru'] as $index => $locale) {
                if (trim(mb_strtolower($titles[$locale])) === trim(mb_strtolower($knownTitles[$index]))) {
                    return $slug;
                }
            }
        }

        return null;
    }

    public function down(): void
    {
        Schema::table('cms_page_section_items', function (Blueprint $table): void {
            $table->dropUnique(['section_id', 'target_market_id']);
            $table->dropUnique(['section_id', 'activity_id']);
            $table->dropConstrainedForeignId('target_market_id');
            $table->dropConstrainedForeignId('activity_id');
        });
        Schema::table('cms_target_markets', function (Blueprint $table): void {
            $table->dropColumn('fallback_image');
        });
        Schema::table('cms_activity_translations', function (Blueprint $table): void {
            $table->dropColumn('eyebrow');
        });
        Schema::table('cms_activities', function (Blueprint $table): void {
            $table->dropColumn('fallback_image');
        });
    }
};
