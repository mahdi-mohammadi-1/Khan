<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RemainingModuleController extends Controller
{
    private const MAP = [
        'facts' => ['cms_facts', 'cms_fact_translations', 'fact_id', 'key', ['label', 'value']],
        'team' => ['cms_team_members', 'cms_team_member_translations', 'team_member_id', 'slug', ['name', 'role', 'bio', 'message']],
        'documents' => ['cms_documents', 'cms_document_translations', 'document_id', 'slug', ['title', 'description']],
        'testimonials' => ['cms_testimonials', 'cms_testimonial_translations', 'testimonial_id', 'slug', ['quote', 'name', 'role', 'company']],
        'jobs' => ['cms_jobs', 'cms_job_translations', 'job_id', 'slug', ['title', 'location', 'employment_type', 'summary', 'description']],
        'brands' => ['cms_brands', 'cms_brand_translations', 'brand_id', 'slug', ['name', 'description', 'relationship']],
    ];

    private function config(string $module): array
    {
        abort_unless(isset(self::MAP[$module]), 404);

        return self::MAP[$module];
    }

    public function publicIndex(Request $request, string $module)
    {
        $locale = in_array($request->input('locale', 'en'), ['en', 'fa', 'ru'], true)
            ? $request->input('locale', 'en')
            : 'en';
        $rows = $this->rows($module, $locale, true);
        $mediaIds = $rows->map(fn ($row) => $row->logo_id ?? $row->photo_id ?? null)->filter()->unique();
        $mediaPaths = $mediaIds->isEmpty()
            ? collect()
            : DB::table('media_assets')->whereIn('id', $mediaIds)->pluck('path', 'id');

        $rows->each(function ($row) use ($mediaPaths): void {
            $translation = $row->translations->first();
            if ($translation) {
                foreach ((array) $translation as $key => $value) {
                    if (! in_array($key, ['id', 'locale'], true)) {
                        $row->{$key} = $value;
                    }
                }
            }

            $mediaId = $row->logo_id ?? $row->photo_id ?? null;
            $row->imageUrl = $mediaPaths->has($mediaId) ? '/storage/media/'.$mediaPaths->get($mediaId) : null;
            $row->title = $row->name ?? $row->label ?? $row->title ?? null;
        });

        return response()->json(['data' => $rows]);
    }

    public function index(Request $request, string $module)
    {
        return response()->json(['data' => $this->rows($module, null, false)]);
    }

    private function rows(string $module, ?string $locale, bool $publishedOnly)
    {
        [$table, $translationsTable, $foreignKey] = $this->config($module);
        $query = DB::table($table)->orderBy('sort_order');
        if ($publishedOnly) {
            $query->where('status', 'published');
        }
        $rows = $query->get();
        if ($rows->isEmpty()) {
            return $rows;
        }

        $translations = DB::table($translationsTable)
            ->whereIn($foreignKey, $rows->pluck('id'))
            ->when($locale, fn ($query) => $query->where('locale', $locale))
            ->get()
            ->groupBy($foreignKey);

        return $rows->each(function ($row) use ($translations): void {
            $row->translations = $translations->get($row->id, collect());
        });
    }

    public function store(Request $request, string $module)
    {
        return $this->save($request, $module);
    }

    public function update(Request $request, int $id, string $module)
    {
        return $this->save($request, $module, $id);
    }

    private function save(Request $request, string $module, ?int $id = null)
    {
        [$table, $translationsTable, $foreignKey, $slugField, $fields] = $this->config($module);
        $rules = [
            'status' => ['required', Rule::in(['draft', 'published'])],
            'sort_order' => 'required|integer|min:0|max:10000',
            $slugField => ['required', 'alpha_dash', 'max:120', Rule::unique($table, $slugField)->ignore($id)],
            'translations' => 'required|array',
            'translations.en' => 'required|array',
            'translations.fa' => 'required|array',
            'translations.ru' => 'required|array',
        ];

        $primaryField = $fields[0];
        foreach (['en', 'fa', 'ru'] as $locale) {
            $rules["translations.$locale.$primaryField"] = 'required|string|max:500';
        }
        foreach ($fields as $field) {
            $rules["translations.*.$field"] = 'nullable|string|max:10000';
        }

        foreach (['photo_id', 'file_id', 'logo_id'] as $field) {
            $rules[$field] = ['nullable', 'integer', Rule::exists('media_assets', 'id')];
        }
        $rules += [
            'website' => 'nullable|url|max:500',
            'group_key' => 'nullable|string|max:80',
            'kind' => 'nullable|string|max:80',
            'category_key' => 'nullable|string|max:80',
            'document_updated_at' => 'nullable|date',
            'deadline' => 'nullable|date',
        ];

        $data = Validator::make($request->all(), $rules)->validate();
        $base = collect($request->only([
            $slugField, 'group_key', 'photo_id', 'kind', 'file_id', 'document_updated_at',
            'deadline', 'category_key', 'logo_id', 'website', 'status', 'sort_order',
        ]))->filter(fn ($value) => $value !== null)->all();
        $base['updated_at'] = now();

        DB::transaction(function () use (&$id, $table, $translationsTable, $foreignKey, $fields, $base, $data, $module): void {
            $before = null;
            if ($id !== null) {
                $record = DB::table($table)->where('id', $id)->first();
                abort_unless($record, 404);
                $before = [
                    'record' => $record,
                    'translations' => DB::table($translationsTable)->where($foreignKey, $id)->get(),
                ];
                DB::table($table)->where('id', $id)->update($base);
                $action = 'updated';
            } else {
                $base['created_at'] = now();
                $id = DB::table($table)->insertGetId($base);
                $action = 'created';
            }

            foreach (['en', 'fa', 'ru'] as $locale) {
                $translation = $data['translations'][$locale];
                $values = ['locale' => $locale];
                foreach ($fields as $field) {
                    $values[$field] = $translation[$field] ?? '';
                }
                DB::table($translationsTable)->updateOrInsert([$foreignKey => $id, 'locale' => $locale], $values);
            }

            DB::table('cms_audit_logs')->insert([
                'user_id' => auth()->id(),
                'entity_type' => 'remaining:'.$module,
                'entity_id' => $id,
                'action' => $action,
                'before_data' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
                'after_data' => json_encode([
                    'record' => DB::table($table)->where('id', $id)->first(),
                    'translations' => DB::table($translationsTable)->where($foreignKey, $id)->get(),
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => now(),
            ]);
        });

        return response()->json(['data' => DB::table($table)->where('id', $id)->first()], $request->isMethod('post') ? 201 : 200);
    }

    public function destroy(int $id, string $module)
    {
        [$table, $translationsTable, $foreignKey] = $this->config($module);
        $record = DB::table($table)->where('id', $id)->first();
        abort_unless($record, 404);

        DB::transaction(function () use ($table, $translationsTable, $foreignKey, $module, $id, $record): void {
            $translations = DB::table($translationsTable)->where($foreignKey, $id)->get();
            DB::table($table)->where('id', $id)->delete();
            DB::table('cms_audit_logs')->insert([
                'user_id' => auth()->id(),
                'entity_type' => 'remaining:'.$module,
                'entity_id' => $id,
                'action' => 'deleted',
                'before_data' => json_encode(['record' => $record, 'translations' => $translations], JSON_UNESCAPED_UNICODE),
                'after_data' => null,
                'created_at' => now(),
            ]);
        });

        return response()->noContent();
    }
}
