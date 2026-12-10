<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catSnake = Category::create([
            'name' => 'Colubrids & Pythons',
            'slug' => 'colubrids-pythons',
            'requires_special_shipping' => true,
        ]);

        $catGecko = Category::create([
            'name' => 'Geckos & Lizards',
            'slug' => 'geckos-lizards',
            'requires_special_shipping' => true,
        ]);

        $catPredator = Category::create([
            'name' => 'Predator Fish',
            'slug' => 'predator-fish',
            'requires_special_shipping' => true,
        ]);

        $catSupply = Category::create([
            'name' => 'Enclosures & Feeders',
            'slug' => 'enclosures-feeders',
            'requires_special_shipping' => false,
        ]);

        $supSurabaya = Supplier::create([
            'name' => 'Surabaya Gecko & Reptile Farm',
            'contact_person' => 'Hendra Wijaya',
            'phone' => '081234567890',
            'city' => 'Surabaya',
            'specialty' => 'Leopard Gecko & Ball Python',
        ]);

        $supKalimantan = Supplier::create([
            'name' => 'Kapuas Predator Aquatics',
            'contact_person' => 'Rudi Hartono',
            'phone' => '081398765432',
            'city' => 'Pontianak',
            'specialty' => 'Channa & Peacock Bass',
        ]);

        $supSupply = Supplier::create([
            'name' => 'IndoHerp & Aqua Supply',
            'contact_person' => 'Sinta Dewi',
            'phone' => '085711223344',
            'city' => 'Sidoarjo',
            'specialty' => 'Terrarium, Heating & Carnivore Pellets',
        ]);

        $products = [
            [
                'category_id' => $catGecko->id,
                'supplier_id' => $supSurabaya->id,
                'sku' => 'REP-LG-001',
                'name' => 'Leopard Gecko',
                'species_morph' => 'Tremper Albino (Juvenile)',
                'price' => 350000,
                'stock' => 8,
                'is_live_animal' => true,
                'status' => 'available',
                'description' => 'Sehat, makan lancar jangkrik & ulat hongkong, anatomi lengkap.',
            ],
            [
                'category_id' => $catSnake->id,
                'supplier_id' => $supSurabaya->id,
                'sku' => 'REP-BP-002',
                'name' => 'Ball Python',
                'species_morph' => 'Pastel Banana (60 cm)',
                'price' => 1450000,
                'stock' => 3,
                'is_live_animal' => true,
                'status' => 'available',
                'description' => 'Jinak karakter calm, rutin makan mencit afkir setiap 7 hari.',
            ],
            [
                'category_id' => $catPredator->id,
                'supplier_id' => $supKalimantan->id,
                'sku' => 'FSH-CH-003',
                'name' => 'Channa Marulioides',
                'species_morph' => 'Yellow Sentarum (14-15 cm)',
                'price' => 450000,
                'stock' => 5,
                'is_live_animal' => true,
                'status' => 'available',
                'description' => 'Bunga mulai pecah, mental flaring aktif, karantina tuntas.',
            ],
            [
                'category_id' => $catPredator->id,
                'supplier_id' => $supKalimantan->id,
                'sku' => 'FSH-PB-004',
                'name' => 'Peacock Bass Kelberi',
                'species_morph' => 'Bahia Gold (12 cm)',
                'price' => 320000,
                'stock' => 2,
                'is_live_animal' => true,
                'status' => 'quarantine',
                'description' => 'Baru masuk batch karantina 3 hari, siap kirim minggu depan.',
            ],
            [
                'category_id' => $catSupply->id,
                'supplier_id' => $supSupply->id,
                'sku' => 'SUP-HT-005',
                'name' => 'Ceramic Heat Emitter 50W + Socket',
                'species_morph' => 'Non-Light Heating',
                'price' => 125000,
                'stock' => 20,
                'is_live_animal' => false,
                'status' => 'available',
                'description' => 'Pemanas kandang reptil tanpa cahaya, aman untuk siklus malam.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
