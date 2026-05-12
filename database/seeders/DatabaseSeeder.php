<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin SnackJoy',
            'email' => 'adminsnackjoy@gmail.com',
            'password' => Hash::make('snackjoy03'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
        ]);

        User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
        ]);

        $categories = [
            ['name' => 'Keripik', 'slug' => 'keripik', 'description' => 'Aneka keripik renyah'],
            ['name' => 'Kue Kering', 'slug' => 'kue-kering', 'description' => 'Kue kering lezat'],
            ['name' => 'Cokelat', 'slug' => 'cokelat', 'description' => 'Aneka cokelat'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Minuman segar'],
            ['name' => 'Kacang', 'slug' => 'kacang', 'description' => 'Aneka kacang'],
            ['name' => 'Permen', 'slug' => 'permen', 'description' => 'Aneka permen'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            [
                'category_id' => 1, 'name' => 'Keripik Singkong Pedas', 'slug' => 'keripik-singkong-pedas',
                'description' => 'Keripik singkong dengan bumbu pedas yang menggugah selera. Cocok untuk teman santai dan nonton film.',
                'price' => 15000, 'dietary_tags' => 'gluten_free', 'stock' => 100, 'sold_count' => 45,
            ],
            [
                'category_id' => 1, 'name' => 'Keripik Bayam Crispy', 'slug' => 'keripik-bayam-crispy',
                'description' => 'Keripik bayam renyah dengan kandungan serat tinggi. Camilan sehat yang tetap nikmat!',
                'price' => 18000, 'dietary_tags' => 'low_calorie,gluten_free', 'stock' => 75, 'sold_count' => 32,
            ],
            [
                'category_id' => 2, 'name' => 'Kue Kering Almond', 'slug' => 'kue-kering-almond',
                'description' => 'Kue kering almond premium dengan rasa gurih dan manis yang pas. Dibuat dari almond asli.',
                'price' => 35000, 'dietary_tags' => 'high_protein', 'stock' => 50, 'sold_count' => 28,
            ],
            [
                'category_id' => 2, 'name' => 'Kue Kering Oatmeal', 'slug' => 'kue-kering-oatmeal',
                'description' => 'Kue kering oatmeal dengan campuran kismis. Tinggi serat dan rendah gula, cocok untuk diet.',
                'price' => 28000, 'dietary_tags' => 'low_calorie', 'stock' => 60, 'sold_count' => 20,
            ],
            [
                'category_id' => 3, 'name' => 'Cokelat Dark 70%', 'slug' => 'cokelat-dark-70',
                'description' => 'Cokelat hitam dengan kandungan kakao 70%. Antioksidan tinggi dan rendah gula.',
                'price' => 25000, 'dietary_tags' => 'low_calorie,gluten_free', 'stock' => 80, 'sold_count' => 55,
            ],
            [
                'category_id' => 3, 'name' => 'Cokelat Protein Bar', 'slug' => 'cokelat-protein-bar',
                'description' => 'Protein bar cokelat dengan 15g protein per sajian. Camilan sehat setelah olahraga.',
                'price' => 30000, 'dietary_tags' => 'high_protein', 'stock' => 65, 'sold_count' => 40,
            ],
            [
                'category_id' => 4, 'name' => 'Teh Hijau Matcha', 'slug' => 'teh-hijau-matcha',
                'description' => 'Teh hijau matcha asli Jepang. Kaya antioksidan dan membantu metabolisme tubuh.',
                'price' => 22000, 'dietary_tags' => 'low_calorie,gluten_free', 'stock' => 90, 'sold_count' => 38,
            ],
            [
                'category_id' => 4, 'name' => 'Smoothie Berry Protein', 'slug' => 'smoothie-berry-protein',
                'description' => 'Minuman smoothie berry dengan tambahan protein. Segar dan mengenyangkan.',
                'price' => 27000, 'dietary_tags' => 'high_protein', 'stock' => 45, 'sold_count' => 25,
            ],
            [
                'category_id' => 5, 'name' => 'Kacang Almond Panggang', 'slug' => 'kacang-almond-panggang',
                'description' => 'Kacang almond panggang dengan sedikit garam laut. Sumber protein dan lemak sehat.',
                'price' => 32000, 'dietary_tags' => 'high_protein,gluten_free', 'stock' => 70, 'sold_count' => 48,
            ],
            [
                'category_id' => 5, 'name' => 'Kacang Edamame Panggang', 'slug' => 'kacang-edamame-panggang',
                'description' => 'Edamame panggang renyah dengan rasa gurih. Camilan rendah kalori tinggi protein.',
                'price' => 20000, 'dietary_tags' => 'low_calorie,high_protein', 'stock' => 55, 'sold_count' => 30,
            ],
            [
                'category_id' => 6, 'name' => 'Permen Jahe Herbal', 'slug' => 'permen-jahe-herbal',
                'description' => 'Permen jahe alami yang menghangatkan tubuh. Tanpa gula buatan, aman untuk diet.',
                'price' => 12000, 'dietary_tags' => 'low_calorie', 'stock' => 120, 'sold_count' => 60,
            ],
            [
                'category_id' => 6, 'name' => 'Permen Protein Energi', 'slug' => 'permen-protein-energi',
                'description' => 'Permen energi dengan tambahan protein dan vitamin. Cocok untuk aktivitas harian.',
                'price' => 16000, 'dietary_tags' => 'high_protein', 'stock' => 85, 'sold_count' => 35,
            ],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }

        $order = Order::create([
            'user_id' => 2,
            'order_number' => 'SNACK202601010001',
            'total_amount' => 45000,
            'status' => 'completed',
            'payment_method' => 'transfer',
            'shipping_address' => 'Jl. Merdeka No. 123, Jakarta Pusat, 10110',
            'notes' => 'Pesan di antar jam 10-12',
        ]);

        OrderItem::create(['order_id' => $order->id, 'product_id' => 1, 'quantity' => 2, 'price' => 15000]);
        OrderItem::create(['order_id' => $order->id, 'product_id' => 5, 'quantity' => 1, 'price' => 25000]);

        $order2 = Order::create([
            'user_id' => 3,
            'order_number' => 'SNACK202601020001',
            'total_amount' => 60000,
            'status' => 'processing',
            'payment_method' => 'cod',
            'shipping_address' => 'Jl. Sudirman No. 45, Jakarta Selatan, 12190',
        ]);

        OrderItem::create(['order_id' => $order2->id, 'product_id' => 6, 'quantity' => 2, 'price' => 30000]);

        $order3 = Order::create([
            'user_id' => 2,
            'order_number' => 'SNACK202601030001',
            'total_amount' => 82000,
            'status' => 'completed',
            'payment_method' => 'transfer',
            'shipping_address' => 'Jl. Merdeka No. 123, Jakarta Pusat, 10110',
        ]);

        OrderItem::create(['order_id' => $order3->id, 'product_id' => 9, 'quantity' => 1, 'price' => 32000]);
        OrderItem::create(['order_id' => $order3->id, 'product_id' => 10, 'quantity' => 1, 'price' => 20000]);
        OrderItem::create(['order_id' => $order3->id, 'product_id' => 7, 'quantity' => 1, 'price' => 22000]);

        $order4 = Order::create([
            'user_id' => 3,
            'order_number' => 'SNACK202601040001',
            'total_amount' => 52000,
            'status' => 'pending',
            'payment_method' => 'transfer',
            'shipping_address' => 'Jl. Sudirman No. 45, Jakarta Selatan, 12190',
        ]);

        OrderItem::create(['order_id' => $order4->id, 'product_id' => 3, 'quantity' => 1, 'price' => 35000]);
        OrderItem::create(['order_id' => $order4->id, 'product_id' => 12, 'quantity' => 1, 'price' => 12000]);
    }
}
