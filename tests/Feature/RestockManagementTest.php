<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Tes transaksi restock: stok nambah, status berubah, dan validasi supplier-produk.
class RestockManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Supplier $supplier;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapin admin, kategori, supplier, dan produk stok kosong.
        $this->admin = User::factory()->create([
            'role_id' => Role::where('name', 'admin')->value('id'),
        ]);

        $this->actingAs($this->admin);

        $category = Category::create([
            'name' => 'Geckos & Lizards',
            'slug' => 'geckos-lizards',
            'requires_special_shipping' => true,
        ]);

        $this->supplier = Supplier::create([
            'name' => 'Surabaya Gecko Farm',
            'contact_person' => 'Hendra Wijaya',
            'phone' => '081234567890',
            'city' => 'Surabaya',
            'specialty' => 'Leopard Gecko',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'supplier_id' => $this->supplier->id,
            'sku' => 'REP-LG-001',
            'name' => 'Leopard Gecko',
            'price' => 350000,
            'stock' => 0,
            'is_live_animal' => true,
            'status' => 'out_of_stock',
        ]);
    }

    public function test_admin_can_record_restock_and_stock_is_incremented(): void
    {
        // Restock 15 ekor: stok harus naik dan status jadi available.
        $response = $this->post(route('admin.restocks.store'), [
            'supplier_id' => $this->supplier->id,
            'product_id' => $this->product->id,
            'qty_added' => 15,
            'unit_cost' => 250000,
            'batch_notes' => 'Batch karantina 3 hari.',
            'restocked_at' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('restocks', [
            'product_id' => $this->product->id,
            'supplier_id' => $this->supplier->id,
            'received_by' => $this->admin->id,
            'qty_added' => 15,
        ]);

        $product = $this->product->fresh();

        $this->assertSame(15, $product->stock);
        $this->assertSame('available', $product->status);
    }

    public function test_restock_requires_product_from_selected_supplier(): void
    {
        // Produk dari supplier lain harus ditolak, stok tetap 0.
        $otherSupplier = Supplier::create([
            'name' => 'Kalimantan Channa Breeder',
            'contact_person' => 'Rudi',
            'phone' => '081398765432',
            'city' => 'Pontianak',
            'specialty' => 'Channa',
        ]);

        $response = $this->post(route('admin.restocks.store'), [
            'supplier_id' => $otherSupplier->id,
            'product_id' => $this->product->id,
            'qty_added' => 10,
            'unit_cost' => 100000,
        ]);

        $response->assertSessionHasErrors('product_id');
        $this->assertDatabaseCount('restocks', 0);
        $this->assertSame(0, $this->product->fresh()->stock);
    }

    public function test_restock_quantity_must_be_at_least_one(): void
    {
        // Jumlah 0 nggak masuk akal buat barang masuk.
        $response = $this->post(route('admin.restocks.store'), [
            'supplier_id' => $this->supplier->id,
            'product_id' => $this->product->id,
            'qty_added' => 0,
            'unit_cost' => 100000,
        ]);

        $response->assertSessionHasErrors('qty_added');
        $this->assertDatabaseCount('restocks', 0);
    }

    public function test_restock_requires_unit_cost(): void
    {
        // Harga satuan wajib diisi buat catatan pengeluaran.
        $response = $this->post(route('admin.restocks.store'), [
            'supplier_id' => $this->supplier->id,
            'product_id' => $this->product->id,
            'qty_added' => 5,
        ]);

        $response->assertSessionHasErrors('unit_cost');
        $this->assertDatabaseCount('restocks', 0);
    }

    public function test_restock_does_not_change_quarantine_status(): void
    {
        // Produk karantina tetap karantina walau stoknya nambah.
        $this->product->update(['stock' => 3, 'status' => 'quarantine']);

        $response = $this->post(route('admin.restocks.store'), [
            'supplier_id' => $this->supplier->id,
            'product_id' => $this->product->id,
            'qty_added' => 2,
            'unit_cost' => 175000,
        ]);

        $response->assertRedirect();

        $product = $this->product->fresh();

        $this->assertSame(5, $product->stock);
        $this->assertSame('quarantine', $product->status);
    }
}
