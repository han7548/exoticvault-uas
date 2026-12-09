<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Tes RBAC: cek siapa yang boleh masuk route admin dan siapa yang kena 403.
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seluruh route baca admin yang sudah tersedia di branch develop.
     *
     * @var list<string>
     */
    private const ADMIN_READ_ROUTES = [
        'admin.products.index',
        'admin.products.create',
        'admin.suppliers.index',
        'admin.suppliers.create',
        'admin.restocks.index',
        'admin.restocks.create',
    ];

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        // Belum login: semua route admin harus dilempar ke halaman login.
        foreach (self::ADMIN_READ_ROUTES as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }
    }

    public function test_customer_cannot_access_admin_modules(): void
    {
        // Customer nggak boleh buka route admin, termasuk saat mencoba POST.
        $customer = $this->userWithRole('customer');

        foreach (self::ADMIN_READ_ROUTES as $routeName) {
            $this->actingAs($customer)->get(route($routeName))->assertForbidden();
        }

        $this->actingAs($customer)->post(route('admin.products.store'), [])->assertForbidden();
        $this->actingAs($customer)->post(route('admin.suppliers.store'), [])->assertForbidden();
        $this->actingAs($customer)->post(route('admin.restocks.store'), [])->assertForbidden();
    }

    public function test_courier_cannot_access_admin_modules(): void
    {
        // Kurir juga nggak boleh masuk area admin.
        $courier = $this->userWithRole('courier');

        foreach (self::ADMIN_READ_ROUTES as $routeName) {
            $this->actingAs($courier)->get(route($routeName))->assertForbidden();
        }

        $this->actingAs($courier)->post(route('admin.products.store'), [])->assertForbidden();
        $this->actingAs($courier)->post(route('admin.suppliers.store'), [])->assertForbidden();
        $this->actingAs($courier)->post(route('admin.restocks.store'), [])->assertForbidden();
    }

    public function test_admin_can_access_every_existing_admin_module(): void
    {
        // Admin harus bisa membuka semua route admin yang ada.
        $admin = $this->userWithRole('admin');

        foreach (self::ADMIN_READ_ROUTES as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }

    private function userWithRole(string $role): User
    {
        // Bikin user dengan role tertentu buat kebutuhan tes.
        return User::factory()->create([
            'role_id' => Role::where('name', $role)->value('id'),
        ]);
    }
}
