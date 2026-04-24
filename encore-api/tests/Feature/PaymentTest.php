<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Family;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Skip if Stripe keys not configured
        if (!config('services.stripe.secret')) {
            $this->markTestSkipped('Stripe keys not configured');
        }

        // Seed contact types untuk foreign key
        $this->seed(\Database\Seeders\ContactTypeSeeder::class);
    }

    public function test_create_payment_intent_requires_authentication()
    {
        $response = $this->postJson('/api/payments/create-payment-intent', [
            'amount' => 10.00,
            'currency' => 'usd'
        ]);

        $response->assertStatus(401);
    }

    public function test_create_payment_intent_with_valid_data()
    {
        $user = User::factory()->create(['role' => 'family']);
        Family::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user, 'api')
            ->postJson('/api/payments/create-payment-intent', [
                'amount' => 10.00,
                'currency' => 'usd',
                'description' => 'Test payment'
            ]);

        if (config('services.stripe.secret')) {
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'client_secret',
                        'payment_intent_id',
                        'amount',
                        'currency',
                        'status'
                    ]
                ]);
        } else {
            $response->assertStatus(500);
        }
    }

    public function test_create_payment_intent_validates_amount()
    {
        $user = User::factory()->create(['role' => 'family']);
        Family::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'api')
            ->postJson('/api/payments/create-payment-intent', [
                'amount' => 0.25, // Below minimum
                'currency' => 'usd'
            ]);


        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_create_payment_intent_validates_currency()
    {
        $user = User::factory()->create(['role' => 'family']);
        Family::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'api')
            ->postJson('/api/payments/create-payment-intent', [
                'amount' => 10.00,
                'currency' => 'invalid'
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['currency']);
    }

    public function test_create_customer_requires_authentication()
    {
        $response = $this->postJson('/api/payments/create-customer');

        $response->assertStatus(401);
    }

    public function test_create_customer_with_valid_data()
    {
        $user = User::factory()->create(['role' => 'family']);
        Family::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user, 'api')
            ->postJson('/api/payments/create-customer');

        if (config('services.stripe.secret')) {
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'customer_id',
                        'is_existing'
                    ]
                ]);
        } else {
            $response->assertStatus(500);
        }
    }

    public function test_create_ephemeral_key_requires_authentication()
    {
        $response = $this->postJson('/api/payments/create-ephemeral-key', [
            'customer_id' => 'cus_test123'
        ]);

        $response->assertStatus(401);
    }

    public function test_webhook_endpoint_is_public()
    {
        $response = $this->postJson('/api/payments/webhook', [], [
            'Stripe-Signature' => 'invalid_signature'
        ]);

        // Should not be 401 (unauthorized), but may be 400 (bad signature)
        $this->assertNotEquals(401, $response->getStatusCode());
    }

    public function test_webhook_handles_invalid_signature()
    {
        $response = $this->postJson('/api/payments/webhook', [
            'type' => 'payment_intent.succeeded'
        ], [
            'Stripe-Signature' => 'invalid_signature'
        ]);

        $response->assertStatus(400)
            ->assertJson(['error' => 'Invalid signature']);
    }
}
