<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Tenant;
use App\Models\ClientSubscription;
use App\Models\Service;
use Carbon\Carbon;

class SubscriptionControllerTest extends TestCase
{
//    use RefreshDatabase;

    /**
     * Test demo subscription creation.
     *
     * @return void
     */
    public function test_can_create_demo_subscription()
    {
        tenancy()->central(function (){
            $data = [
                'user_id' => 2,
                'company_id' => 1,
                'service_id' => 1,
            ];

            $response = $this->postJson('/api/subscriptions/demo', $data);

            $response->assertStatus(201);
        });
    }

    /**
     * Test trial subscription creation.
     *
     * @return void
     */
    public function test_can_create_trial_subscription()
    {
        $trialDays = 30;
        $data = [
            'email' => 'trial@example.com',
            'company' => 'Trial Company',
            'trial_days' => $trialDays,
        ];

        $response = $this->postJson('/api/subscriptions/trial', $data);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'tenant', 'subscription']);

        $this->assertDatabaseHas('tenants', [
            'id' => $response->json('tenant.id'),
            'email' => 'trial@example.com',
        ]);

        $subscription = ClientSubscription::where('tenant_id', $response->json('tenant.id'))->first();
        $this->assertNotNull($subscription);
        $this->assertEquals('trial', $subscription->plan_name);
        $this->assertNotNull($subscription->ends_at);
        $this->assertTrue(Carbon::parse($subscription->ends_at)->isFuture());
    }

    /**
     * Test subscription suspension.
     *
     * @return void
     */
    public function test_can_suspend_subscription()
    {
        $tenant = Tenant::factory()->create();
        $subscription = ClientSubscription::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => 'active',
        ]);

        $response = $this->postJson("/api/subscriptions/suspend", ['tenant_id' => $tenant->id]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Subscription suspended successfully']);

        $this->assertDatabaseHas('client_subscriptions', [
            'id' => $subscription->id,
            'status' => 'suspended',
        ]);
    }

    /**
     * Test subscription reactivation.
     *
     * @return void
     */
    public function test_can_reactivate_subscription()
    {
        $tenant = Tenant::factory()->create();
        $subscription = ClientSubscription::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => 'suspended',
        ]);

        $response = $this->postJson("/api/subscriptions/reactivate", ['tenant_id' => $tenant->id]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Subscription reactivated successfully']);

        $this->assertDatabaseHas('client_subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test paid subscription creation.
     *
     * @return void
     */
    public function test_can_create_subscription()
    {
        $tenant = Tenant::factory()->create();
        $service = Service::factory()->create();

        $data = [
            'tenant_id' => $tenant->id,
            'service_id' => $service->id,
        ];

        $response = $this->postJson('/api/subscriptions/create', $data);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'subscription']);

        $this->assertDatabaseHas('client_subscriptions', [
            'tenant_id' => $tenant->id,
            'service_id' => $service->id,
            'plan_name' => $service->name,
            'price' => $service->price,
            'status' => 'active',
        ]);
    }
}
