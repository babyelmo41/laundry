<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_cannot_open_master_data(): void
    {
        $this->seed();
        $kasir = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();

        $this->actingAs($kasir)
            ->get(route('service-categories.index'))
            ->assertForbidden();
    }

    public function test_operator_cannot_open_customers(): void
    {
        $this->seed();
        $operator = User::where('email', 'operator.bjm@laundry.test')->firstOrFail();

        $this->actingAs($operator)
            ->get(route('customers.index'))
            ->assertForbidden();
    }

    public function test_kasir_can_create_customer(): void
    {
        $this->seed();
        $kasir = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();

        $response = $this->actingAs($kasir)->post(route('customers.store'), [
            'name' => 'Pelanggan Kasir',
            'phone' => '081299999999',
            'email' => 'kasir.customer@example.test',
            'type' => 'umum',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['phone' => '081299999999']);
    }

    public function test_kasir_cannot_create_payment_method(): void
    {
        $this->seed();
        $kasir = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();

        $this->actingAs($kasir)
            ->post(route('payment-methods.store'), [
                'code' => 'NEW',
                'name' => 'Metode Baru',
                'type' => 'cash',
            ])
            ->assertForbidden();
    }

    public function test_overlapping_branch_price_is_rejected(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@laundry.test')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();
        $service = Service::where('code', 'KIL-CS')->firstOrFail();

        $this->actingAs($owner)
            ->post(route('branch-prices.store'), [
                'branch_id' => $smd->id,
                'service_id' => $service->id,
                'price' => 9000,
                'effective_from' => now()->subHour()->format('Y-m-d H:i:s'),
                'effective_until' => null,
            ])
            ->assertSessionHasErrors('effective_from')
            ->assertStatus(302);
    }

    public function test_used_category_cannot_be_deleted(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@laundry.test')->firstOrFail();
        $category = ServiceCategory::where('name', 'Kiloan')->firstOrFail();

        $this->actingAs($owner)
            ->delete(route('service-categories.destroy', $category))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('service_categories', ['id' => $category->id]);
    }

    public function test_owner_can_open_all_master_data_pages(): void
    {
        $this->seed();
        $owner = User::where('email', 'owner@laundry.test')->firstOrFail();

        foreach ([
            'service-categories.index',
            'services.index',
            'branch-prices.index',
            'payment-methods.index',
            'customers.index',
        ] as $routeName) {
            $this->actingAs($owner)->get(route($routeName))->assertOk();
        }
    }
}
