<?php
namespace App\Http\Controllers\Cms;use App\Http\Controllers\Controller;use App\Http\Requests\Cms\EditorialRequest;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;
abstract class EditorialController extends Controller
{
    protected string $model;
    protected bool $supportsGallery = false;

    private function publicQuery()
    {
        return ($this->model)::with(array_merge(
            ['translations', 'category.translations'],
            $this->supportsGallery ? ['images.media'] : [],
        ))
            ->where('status', 'published')
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function publicShow(Request $request, string $slug)
    {
        $locale = in_array($request->get('locale'), ['en', 'fa', 'ru'], true) ? $request->get('locale') : 'en';
        $entry = $this->publicQuery()->where('slug', $slug)->firstOrFail();
        $translation = $entry->translations->firstWhere('locale', $locale)
            ?? $entry->translations->firstWhere('locale', 'en');

        return response()->json(['data' => [
            'id' => $entry->id,
            'slug' => $entry->slug,
            'imageId' => $entry->image_id,
            'imageUrl' => $entry->image_id ? '/storage/media/'.DB::table('media_assets')->where('id', $entry->image_id)->value('path') : null,
            'featured' => $entry->is_featured,
            'publishedAt' => $entry->published_at,
            'title' => $translation?->title,
            'summary' => $translation?->summary,
            'body' => $translation?->body,
            'gallery' => $this->supportsGallery
                ? $entry->images->map(fn ($image) => ['id' => $image->media_id, 'url' => $image->media?->url])
                : [],
        ]]);
    }

    public function publicIndex(Request $request)
    {
        $locale = in_array($request->get('locale'), ['en', 'fa', 'ru'], true) ? $request->get('locale') : 'en';
        $rows = $this->publicQuery()->orderByDesc('published_at')->paginate(20);
        $mediaIds = $rows->getCollection()->pluck('image_id')->filter()->unique();
        $mediaPaths = $mediaIds->isEmpty()
            ? collect()
            : DB::table('media_assets')->whereIn('id', $mediaIds)->pluck('path', 'id');
        $rows->through(function ($entry) use ($locale, $mediaPaths) {
            $translation = $entry->translations->firstWhere('locale', $locale)
                ?? $entry->translations->firstWhere('locale', 'en');

            return [
                'id' => $entry->id,
                'slug' => $entry->slug,
                'imageId' => $entry->image_id,
                'imageUrl' => $mediaPaths->has($entry->image_id) ? '/storage/media/'.$mediaPaths->get($entry->image_id) : null,
                'featured' => $entry->is_featured,
                'publishedAt' => $entry->published_at,
                'title' => $translation?->title,
                'summary' => $translation?->summary,
                'body' => $translation?->body,
                'gallery' => $this->supportsGallery
                    ? $entry->images->map(fn ($image) => ['id' => $image->media_id, 'url' => $image->media?->url])
                    : [],
            ];
        });

        return response()->json($rows);
    }

    public function index()
    {
        return response()->json(['data' => ($this->model)::with(array_merge(
            ['translations', 'category.translations'],
            $this->supportsGallery ? ['images.media'] : [],
        ))->orderByDesc('id')->get()]);
    }

    public function store(EditorialRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $entry = ($this->model)::create($request->safe()->except(['translations', 'gallery']));
            $this->sync($entry, $request);
            $this->gallery($entry, $request);

            return response()->json(['data' => $entry->load('translations')], 201);
        });
    }

    public function update(EditorialRequest $request, int $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $entry = ($this->model)::findOrFail($id);
            $entry->update($request->safe()->except(['translations', 'gallery']));
            $this->sync($entry, $request);
            $this->gallery($entry, $request);

            return response()->json(['data' => $entry->fresh()->load('translations')]);
        });
    }

    public function destroy(int $id)
    {
        ($this->model)::findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }

    private function gallery($entry, EditorialRequest $request): void
    {
        if (! $this->supportsGallery) {
            return;
        }

        $entry->images()->delete();
        foreach ($request->input('gallery', []) as $order => $mediaId) {
            $entry->images()->create(['media_id' => $mediaId, 'sort_order' => $order]);
        }
    }

    private function sync($entry, EditorialRequest $request): void
    {
        foreach (['en', 'fa', 'ru'] as $locale) {
            $entry->translations()->updateOrCreate(['locale' => $locale], $request->input("translations.$locale"));
        }
    }
}
