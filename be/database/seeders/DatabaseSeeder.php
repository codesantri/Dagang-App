<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Murtaki',
            'email' => 'admin@gmail.com',
        ]);

        // Seed categori 5
        DB::table('categories')->insert([
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Kecantikan',
                'slug' => 'kecantikan',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Peralatan Rumah',
                'slug' => 'peralatan-rumah',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        $insertProducts=[
            [
                'category_id' => 1,
                'image' => null,
                'title' => 'Laptop Gaming Xtreme 15',
                'slug' => '',
                'description' => 'Laptop gaming dengan performa tinggi dan GPU RTX 4060.',
                'price' => 15000000,
                'weight' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'image' => null,
                'title' => 'Headphone Noise Cancelling Pro',
                'slug' => '',
                'description' => 'Headphone wireless dengan fitur active noise cancelling.',
                'price' => 1750000,
                'weight' => 350,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'image' => null,
                'title' => 'Smartwatch Gen 5',
                'slug' => '',
                'description' => 'Smartwatch stylish dengan pemantauan kesehatan lengkap.',
                'price' => 1250000,
                'weight' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'image' => null,
                'title' => 'Bluetooth Speaker Blast 360',
                'slug' => '',
                'description' => 'Speaker portable dengan suara jernih dan bass dalam.',
                'price' => 850000,
                'weight' => 900,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Kategori 2: Fashion
            [
                'category_id' => 2,
                'image' => null,
                'title' => 'Jaket Hoodie Urban Black',
                'slug' => '',
                'description' => 'Jaket hoodie dengan bahan fleece hangat dan desain minimalis.',
                'price' => 350000,
                'weight' => 700,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'image' => null,
                'title' => 'Sneakers Whiteout Vibe',
                'slug' => '',
                'description' => 'Sneakers trendy untuk kegiatan kasual dan olahraga ringan.',
                'price' => 420000,
                'weight' => 1200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'image' => null,
                'title' => 'Backpack Waterproof CityX',
                'slug' => '',
                'description' => 'Tas punggung dengan kompartemen laptop dan bahan anti air.',
                'price' => 280000,
                'weight' => 1500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'image' => null,
                'title' => 'Kaos Basic Oversize',
                'slug' => '',
                'description' => 'Kaos oversized unisex bahan katun premium.',
                'price' => 120000,
                'weight' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Kategori 3: Kecantikan
            [
                'category_id' => 3,
                'image' => null,
                'title' => 'Brightening Serum Glow+',
                'slug' => '',
                'description' => 'Serum wajah dengan kandungan Niacinamide 10%.',
                'price' => 98000,
                'weight' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'image' => null,
                'title' => 'Lipstick Matte Nude',
                'slug' => '',
                'description' => 'Lipstick matte dengan warna natural dan tahan lama.',
                'price' => 65000,
                'weight' => 80,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'image' => null,
                'title' => 'Liquid Foundation Natural Beige',
                'slug' => '',
                'description' => 'Foundation cair ringan dengan hasil akhir natural.',
                'price' => 110000,
                'weight' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'image' => null,
                'title' => 'Skincare Starter Pack',
                'slug' => '',
                'description' => 'Paket skincare basic untuk kulit sehat dan lembab.',
                'price' => 199000,
                'weight' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Kategori 4: Makanan & Minuman
            [
                'category_id' => 4,
                'image' => null,
                'title' => 'Kopi Arabika 250g',
                'slug' => '',
                'description' => 'Kopi arabika asli Gayo, kemasan 250 gram.',
                'price' => 45000,
                'weight' => 250,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'image' => null,
                'title' => 'Keripik Singkong Balado',
                'slug' => '',
                'description' => 'Keripik singkong renyah dengan rasa balado pedas manis.',
                'price' => 18000,
                'weight' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'image' => null,
                'title' => 'Teh Herbal Relaxing',
                'slug' => '',
                'description' => 'Teh herbal untuk relaksasi dan pereda stres.',
                'price' => 22000,
                'weight' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'image' => null,
                'title' => 'Granola Mix Berries 300g',
                'slug' => '',
                'description' => 'Granola sehat dengan campuran buah berry dan madu.',
                'price' => 48000,
                'weight' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Kategori 5: Peralatan Rumah
            [
                'category_id' => 5,
                'image' => null,
                'title' => 'Blender Mini Portable',
                'slug' => '',
                'description' => 'Blender kecil praktis untuk smoothie dan jus sehat.',
                'price' => 290000,
                'weight' => 1400,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'image' => null,
                'title' => 'Lampu LED Sensor Gerak',
                'slug' => '',
                'description' => 'Lampu LED hemat energi dengan sensor gerak otomatis.',
                'price' => 88000,
                'weight' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'image' => null,
                'title' => 'Pengharum Ruangan Natural',
                'slug' => '',
                'description' => 'Pengharum ruangan aroma lavender tahan 30 hari.',
                'price' => 35000,
                'weight' => 250,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 5,
                'image' => null,
                'title' => 'Alat Pel Otomatis SpinDry',
                'slug' => '',
                'description' => 'Alat pel praktis dengan sistem pemeras otomatis.',
                'price' => 175000,
                'weight' => 2200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];



        foreach ($insertProducts as $product) {
            DB::table('products')->insert([
                'category_id' => $product['category_id'],
                'image' => null,
                'title' => $product['title'],
                'slug' => Str::slug($product['title']),
                'description' => $product['description'],
                'price' => $product['price'],
                'weight' => $product['weight'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
