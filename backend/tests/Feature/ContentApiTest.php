<?php

namespace Tests\Feature;

use App\Models\Cms\NewsArticle;
use App\Models\Cms\NewsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_log_in_but_cannot_publish(): void
    {
        $editor = User::factory()->create([
            'email' => 'editor@example.test',
            'password' => 'test-password',
            'content_role' => 'editor',
            'is_content_admin' => false,
        ]);

        $this->postJson('/api/admin/session', ['email' => ' EDITOR@example.test ', 'password' => 'test-password'])
            ->assertOk()->assertJsonPath('authenticated', true);

        $this->actingAs($editor)->postJson('/api/v2/admin/facts', [
            'key' => 'export-volume',
            'status' => 'published',
            'sort_order' => 0,
            'translations' => [
                'en' => ['label' => 'Export volume', 'value' => '10'],
                'fa' => ['label' => 'حجم صادرات', 'value' => '۱۰'],
                'ru' => ['label' => 'Объём экспорта', 'value' => '10'],
            ],
        ])->assertForbidden();
    }

    public function test_viewer_cannot_log_in_to_the_dashboard(): void
    {
        User::factory()->create([
            'email' => 'viewer@example.test',
            'password' => 'test-password',
            'content_role' => 'viewer',
            'is_content_admin' => false,
        ]);

        $this->postJson('/api/admin/session', ['email' => 'viewer@example.test', 'password' => 'test-password'])
            ->assertUnprocessable();
    }

    public function test_dashboard_rejects_incomplete_module_data_and_saves_valid_data(): void
    {
        $admin = User::factory()->create(['is_content_admin' => true]);

        $this->actingAs($admin)->postJson('/api/v2/admin/facts', [
            'key' => 'export-volume',
            'status' => 'draft',
            'sort_order' => 0,
            'translations' => ['en' => ['label' => 'Export volume']],
        ])->assertUnprocessable();

        $this->postJson('/api/v2/admin/facts', [
            'key' => 'export-volume',
            'status' => 'draft',
            'sort_order' => 0,
            'translations' => [
                'en' => ['label' => 'Export volume', 'value' => '10'],
                'fa' => ['label' => 'حجم صادرات', 'value' => '۱۰'],
                'ru' => ['label' => 'Объём экспорта', 'value' => '10'],
            ],
        ])->assertCreated()->assertJsonPath('data.key', 'export-volume');
    }

    public function test_product_gallery_rejects_the_same_media_twice(): void
    {
        $admin = User::factory()->create(['is_content_admin' => true]);
        $categoryId = \DB::table('cms_product_categories')->insertGetId([
            'slug' => 'test-category', 'status' => 'published', 'sort_order' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $mediaId = \DB::table('media_assets')->insertGetId([
            'name' => 'test.png', 'path' => 'media/test.png', 'mime' => 'image/png', 'size' => 10,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $translations = [
            'en' => ['name' => 'Test product'],
            'fa' => ['name' => 'محصول آزمایشی'],
            'ru' => ['name' => 'Тестовый товар'],
        ];

        $this->actingAs($admin)->postJson('/api/v2/admin/products', [
            'slug' => 'test-product', 'category_id' => $categoryId, 'placement' => 'featured',
            'is_featured' => false, 'status' => 'draft', 'sort_order' => 0,
            'translations' => $translations, 'gallery' => [$mediaId, $mediaId],
        ])->assertUnprocessable();
        $this->assertDatabaseCount('cms_products', 0);
    }

    public function test_future_published_editorial_is_not_public_until_its_publish_time(): void
    {
        $category = NewsCategory::create(['slug' => 'trade-guides', 'sort_order' => 0]);
        $future = NewsArticle::create([
            'category_id' => $category->id,
            'slug' => 'scheduled-guide',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);
        $future->translations()->createMany([
            ['locale' => 'en', 'title' => 'Scheduled guide'],
            ['locale' => 'fa', 'title' => 'راهنمای زمان‌بندی‌شده'],
            ['locale' => 'ru', 'title' => 'Запланированное руководство'],
        ]);

        $this->getJson('/api/v2/news?locale=en')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/v2/news/scheduled-guide')->assertNotFound();

        $future->update(['published_at' => now()->subMinute()]);
        $this->getJson('/api/v2/news?locale=en')->assertOk()->assertJsonCount(1, 'data');
    }
}
