<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $this->get(route('admin.suppliers.index'))->assertRedirect(route('login'));
        $this->get(route('admin.restocks.index'))->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_supplier_management(): void
    {
        $customer = $this->userWithRole('customer');

        $this->actingAs($customer)->get(route('admin.suppliers.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.suppliers.store'), [])->assertForbidden();
    }

    public function test_courier_cannot_access_restock_management(): void
    {
        $courier = $this->userWithRole('courier');

        $this->actingAs($courier)->get(route('admin.restocks.index'))->assertForbidden();
        $this->actingAs($courier)->post(route('admin.restocks.store'), [])->assertForbidden();
    }

    public function test_admin_can_access_supplier_and_restock_management(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->get(route('admin.suppliers.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.suppliers.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.restocks.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.restocks.create'))->assertOk();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create([
            'role_id' => Role::where('name', $role)->value('id'),
        ]);
    }
}
