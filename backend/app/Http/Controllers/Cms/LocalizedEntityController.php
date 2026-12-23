<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\LocalizedEntityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

abstract class LocalizedEntityController extends Controller
{
    protected string $model;
    protected array $extraFields = [];

    private function baseFields(): array
    {
        $fields = array_merge(['slug', 'image_id', 'status', 'sort_order'], $this->extraFields);
        if (in_array($this->model, [\App\Models\Cms\Activity::class, \App\Models\Cms\TargetMarket::class], true)) $fields[] = 'fallback_image';
        return $fields;
    }

    public function publicIndex(Request $request)
    {
        $locale = in_array($request->get('locale'), ['en', 'fa', 'ru'], true) ? $request->get('locale') : 'en';
        $rows = ($this->model)::with('translations')->where('status', 'published')->orderBy('sort_order')->get();
        $mediaIds = $rows->pluck('image_id')->filter()->unique();
        $mediaPaths = $mediaIds->isEmpty()
            ? collect()
            : DB::table('media_assets')->whereIn('id', $mediaIds)->pluck('path', 'id');

        return response()->json(['data' => $rows->map(function ($entity) use ($locale, $mediaPaths) {
            $translation = $entity->translations->firstWhere('locale', $locale)
                ?? $entity->translations->firstWhere('locale', 'en');

            return [
                'id' => $entity->id,
                'slug' => $entity->slug,
                'imageId' => $entity->image_id,
                'imageUrl' => $mediaPaths->has($entity->image_id) ? '/storage/media/'.$mediaPaths->get($entity->image_id) : ($entity->fallback_image ?? null),
                'title' => $translation?->title,
                'eyebrow' => $translation?->eyebrow ?? null,
                'summary' => $translation?->summary,
                'description' => $translation?->description,
                'sortOrder' => $entity->sort_order,
                'website' => $entity->website ?? null,
            ];
        })]);
    }

    public function index()
    {
        return response()->json(['data' => ($this->model)::with('translations')->orderBy('sort_order')->get()]);
    }

    public function store(LocalizedEntityRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $entity = ($this->model)::create($request->safe()->only($this->baseFields()));
            $this->sync($entity, $request);

            return response()->json(['data' => $entity->load('translations')], 201);
        });
    }

    public function update(LocalizedEntityRequest $request, int $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $entity = ($this->model)::findOrFail($id);
            $entity->update($request->safe()->only($this->baseFields()));
            $this->sync($entity, $request);

            return response()->json(['data' => $entity->fresh()->load('translations')]);
        });
    }

    public function destroy(int $id)
    {
        ($this->model)::findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }

    private function sync($entity, LocalizedEntityRequest $request): void
    {
        foreach (['en', 'fa', 'ru'] as $locale) {
            $entity->translations()->updateOrCreate(['locale' => $locale], $request->input("translations.$locale"));
        }
    }
}
