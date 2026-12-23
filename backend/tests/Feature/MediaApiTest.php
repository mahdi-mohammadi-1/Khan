<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploading_identical_media_returns_the_existing_database_row(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_content_admin' => true]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');

        $first = $this->actingAs($admin)->post('/api/media', [
            'file' => UploadedFile::fake()->createWithContent('first.png', $png),
        ], ['Accept' => 'application/json'])->assertCreated();
        $second = $this->post('/api/media', [
            'file' => UploadedFile::fake()->createWithContent('renamed-copy.png', $png),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame($first->json('data.id'), $second->json('data.id'));
        $this->assertDatabaseCount('media_assets', 1);
        $this->assertCount(1, Storage::disk('public')->allFiles('media'));
    }
}
