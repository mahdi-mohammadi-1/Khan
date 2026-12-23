<?php

namespace Tests\Feature;

use App\Models\Cms\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_api_returns_only_published_pages(): void
    {
        Page::create(['key' => 'draft-info', 'slug' => 'draft-info', 'status' => 'draft', 'sort_order' => 99]);
        $published = Page::create(['key' => 'company-info', 'slug' => 'company-info', 'status' => 'published', 'sort_order' => 1]);
        $published->translations()->createMany([
            ['locale' => 'en', 'title' => 'Company'],
            ['locale' => 'fa', 'title' => 'شرکت'],
            ['locale' => 'ru', 'title' => 'Компания'],
        ]);

        $this->getJson('/api/v2/pages/company-info?locale=en')
            ->assertOk()->assertJsonPath('data.key', 'company-info')->assertJsonPath('data.title', 'Company');
        $this->getJson('/api/v2/pages/draft-info')->assertNotFound();

        $this->getJson('/api/v2/pages/home?locale=fa')
            ->assertOk()
            ->assertJsonCount(8, 'data.sections')
            ->assertJsonPath('data.sections.1.section_key', 'section-1')
            ->assertJsonCount(3, 'data.sections.1.items')
            ->assertJsonPath('data.sections.7.section_key', 'home-cta');
    }

    public function test_home_activity_and_market_cards_reference_canonical_records(): void
    {
        $home = Page::where('key', 'home')->firstOrFail();
        $activitySection = DB::table('cms_page_sections')->where('page_id', $home->id)->where('section_key', 'section-1')->value('id');
        $marketSection = DB::table('cms_page_sections')->where('page_id', $home->id)->where('section_key', 'section-5')->value('id');

        $this->assertSame(3, DB::table('cms_page_section_items')->where('section_id', $activitySection)->whereNotNull('activity_id')->count());
        $this->assertSame(7, DB::table('cms_page_section_items')->where('section_id', $marketSection)->whereNotNull('target_market_id')->count());
        $this->assertSame(0, DB::table('cms_page_section_items as items')->join('cms_page_section_item_translations as translations', 'translations.item_id', '=', 'items.id')->whereIn('items.section_id', [$activitySection, $marketSection])->count());

        $market = DB::table('cms_page_section_items')->where('section_id', $marketSection)->orderBy('sort_order')->first();
        DB::table('cms_target_market_translations')->where('target_market_id', $market->target_market_id)->where('locale', 'fa')->update(['title' => 'نام بازار از منبع اصلی']);
        $this->getJson('/api/v2/pages/home?locale=fa')->assertOk()->assertJsonPath('data.sections.5.items.0.title', 'نام بازار از منبع اصلی');

        $activity = DB::table('cms_page_section_items')->where('section_id', $activitySection)->value('activity_id');
        $admin = User::factory()->create(['is_content_admin' => true]);
        $this->actingAs($admin)->postJson('/api/v2/admin/pages/'.$home->id.'/sections/'.$activitySection.'/items', [
            'client_key' => 'duplicate-canonical-activity', 'activity_id' => $activity,
            'status' => 'published', 'sort_order' => 9,
        ])->assertUnprocessable();
    }

    public function test_guest_cannot_manage_pages(): void
    {
        $this->getJson('/api/v2/admin/pages')->assertUnauthorized();
    }

    public function test_admin_can_update_a_page_in_all_supported_locales(): void
    {
        $admin = User::factory()->create(['is_content_admin' => true]);
        $page = Page::query()->orderBy('id')->firstOrFail();

        $this->actingAs($admin)->putJson('/api/v2/admin/pages/'.$page->id, [
            'key' => $page->key,
            'slug' => 'about-company',
            'status' => 'published',
            'sort_order' => 1,
            'translations' => [
                'en' => ['title' => 'About'],
                'fa' => ['title' => 'درباره ما'],
                'ru' => ['title' => 'О компании'],
            ],
        ])->assertOk()->assertJsonPath('data.translations.1.title', 'درباره ما');
    }

    public function test_repeated_section_item_create_with_same_client_key_is_idempotent(): void
    {
        $admin = User::factory()->create(['is_content_admin' => true]);
        $page = Page::where('key', 'home')->firstOrFail();
        $section = DB::table('cms_page_sections')->where('page_id', $page->id)->where('section_key', 'section-2')->first();
        $payload = [
            'client_key' => 'client-create-card-123',
            'status' => 'published',
            'sort_order' => 4,
            'translations' => [
                'en' => ['title' => 'Unique new card'],
                'fa' => ['title' => 'کارت یکتای جدید'],
                'ru' => ['title' => 'Новая уникальная карточка'],
            ],
        ];
        $url = '/api/v2/admin/pages/'.$page->id.'/sections/'.$section->id.'/items';

        $first = $this->actingAs($admin)->postJson($url, $payload)->assertCreated();
        $second = $this->postJson($url, $payload)->assertOk();

        $this->assertSame($first->json('id'), $second->json('id'));
        $this->postJson($url, [...$payload, 'client_key' => 'different-request-key'])
            ->assertUnprocessable();
        $this->assertDatabaseCount('cms_page_section_items', 25);
    }

    public function test_section_items_cannot_be_accessed_through_another_page(): void
    {
        $admin = User::factory()->create(['is_content_admin' => true]);
        $firstPage = Page::create(['key' => 'one', 'slug' => 'one', 'status' => 'published', 'sort_order' => 1]);
        $otherPage = Page::create(['key' => 'two', 'slug' => 'two', 'status' => 'published', 'sort_order' => 2]);
        $sectionId = DB::table('cms_page_sections')->insertGetId([
            'page_id' => $otherPage->id,
            'section_key' => 'hero-cards',
            'sort_order' => 0,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->getJson('/api/v2/admin/pages/'.$firstPage->id.'/sections/'.$sectionId.'/items')
            ->assertNotFound();
    }
}
