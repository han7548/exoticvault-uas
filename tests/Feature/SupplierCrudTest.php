<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Restock;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role_id' => Role::where('name', 'admin')->value('id'),
        ]);

        $this->actingAs($this->admin);
    }

    public function test_admin_can_create_supplier(): void
    {
        $response = $this->post(route('admin.suppliers.store'), [
            'name' => 'Borneo Predator Farm',
            'contact_person' => 'Andi Saputra',
            'phone' => '081200000001',
            'city' => 'Balikpapan',
            'specialty' => 'Channa & Peacock Bass',
        ]);

        $response->assertRedirect(route('admin.suppliers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('suppliers', [
            'name' => 'Borneo Predator Farm',
            'city' => 'Balikpapan',
        ]);
    }

    public function test_supplier_requires_mandatory_fields(): void
    {
        $response = $this->post(route('admin.suppliers.store'), []);

        $response->assertSessionHasErrors(['name', 'contact_person', 'phone', 'city']);
        $this->assertDatabaseCount('suppliers', 0);
    }

    public function test_supplier_name_must_be_unique(): void
    {
        $this->makeSupplier();

        $response = $this->post(route('admin.suppliers.store'), [
            'name' => 'Surabaya Gecko Farm',
            'contact_person' => 'Kontak Baru',
            'phone' => '081299999999',
            'city' => 'Surabaya',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('suppliers', 1);
    }

    public function test_admin_can_update_supplier(): void
    {
        $supplier = $this->makeSupplier();

        $response = $this->put(route('admin.suppliers.update', $supplier), [
            'name' => 'Surabaya Gecko Farm',
            'contact_person' => 'Hendra Wijaya',
            'phone' => '081234567890',
            'city' => 'Sidoarjo',
            'specialty' => 'Leopard Gecko & Ball Python',
        ]);

        $response->assertRedirect(route('admin.suppliers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'city' => 'Sidoarjo',
        ]);
    }

    public function test_supplier_used_by_product_cannot_be_deleted(): void
    {
        $supplier = $this->makeSupplier();
        $this->makeProduct($supplier);

        $response = $this->delete(route('admin.suppliers.destroy', $supplier));

        $response->assertRedirect(route('admin.suppliers.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }

    public function test_supplier_used_by_restock_cannot_be_deleted(): void
    {
        $supplier = $this->makeSupplier();
        $product = $this->makeProduct($supplier);

        Restock::create([
            'supplier_id' => $supplier->id,
            'product_id' => $product->id,
            'received_by' => $this->admin->id,
            'qty_added' => 5,
            'unit_cost' => 100000,
            'restocked_at' => now(),
        ]);

        $response = $this->delete(route('admin.suppliers.destroy', $supplier));

        $response->assertRedirect(route('admin.suppliers.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }

    public function test_unused_supplier_can_be_deleted(): void
    {
        $supplier = $this->makeSupplier();

        $response = $this->delete(route('admin.suppliers.destroy', $supplier));

        $response->assertRedirect(route('admin.suppliers.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    private function makeSupplier(array $overrides = []): Supplier
    {
        return Supplier::create(array_merge([
            'name' => 'Surabaya Gecko Farm',
            'contact_person' => 'Hendra Wijaya',
            'phone' => '081234567890',
            'city' => 'Surabaya',
            'specialty' => 'Leopard Gecko',
        ], $overrides));
    }

    private function makeProduct(Supplier $supplier): Product
    {
        $category = Category::create([
            'name' => 'Geckos & Lizards',
            'slug' => 'geckos-lizards',
            'requires_special_shipping' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'sku' => 'REP-TEST-001',
            'name' => 'Leopard Gecko',
            'price' => 350000,
            'stock' => 5,
            'is_live_animal' => true,
            'status' => 'available',
        ]);
    }
}
