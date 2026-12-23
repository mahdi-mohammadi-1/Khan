<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_submit_and_admin_can_manage_messages(): void
    {
        $headers = ['Idempotency-Key' => 'contact-test-request-001'];
        $payload = [
            'name' => 'Test User',
            'phone' => '+93000000000',
            'email' => 'test@example.com',
            'subject' => 'Inquiry',
            'message' => 'A complete test inquiry',
            'locale' => 'en',
        ];
        $response = $this->postJson('/api/messages', $payload, $headers)->assertCreated();
        $this->postJson('/api/messages', $payload, $headers)
            ->assertOk()->assertJsonPath('id', $response->json('id'));
        $this->assertDatabaseCount('contact_messages', 1);

        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com', 'status' => 'new']);
        $this->getJson('/api/v2/admin/messages')->assertUnauthorized();

        $admin = User::factory()->create(['is_content_admin' => true]);
        $this->actingAs($admin);
        $id = $this->getJson('/api/v2/admin/messages')->assertOk()->json('data.0.id');
        $this->patchJson("/api/v2/admin/messages/$id", ['status' => 'read'])
            ->assertOk()->assertJsonPath('status', 'read');
        $this->deleteJson("/api/v2/admin/messages/$id")->assertOk();
        $this->assertDatabaseMissing('contact_messages', ['id' => $id]);
    }

    public function test_message_validation_requires_contact_and_body(): void
    {
        $this->postJson('/api/messages', ['name' => 'Test', 'message' => 'short enough'], ['Idempotency-Key' => 'missing-contact'])->assertUnprocessable();
        $this->postJson('/api/messages', ['name' => 'Test', 'email' => 'test@example.com', 'message' => 'valid message'], [])->assertUnprocessable();
    }
}
