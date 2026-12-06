<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $production = app()->environment('production');
        $password = env('ADMIN_INITIAL_PASSWORD');
        if ($production && !$password && !User::where('role', 'admin')->exists()) {
            // Fallback demo: password default 'password' (dokumentasi README),
            // supaya panel admin tetap bisa diakses di deployment tanpa env.
            // Untuk produksi nyata: set ADMIN_INITIAL_PASSWORD di dashboard Vercel.
            $password = 'password';
            error_log('[artisankopi] ADMIN_INITIAL_PASSWORD kosong; memakai password demo default.');
        }
        if (!$production || $password) {
            User::firstOrCreate(['email' => 'admin@artisankopi.com'], [
                'name' => 'Admin Artisan Kopi',
                'password' => Hash::make($password ?: 'password'),
                'role' => 'admin',
            ]);
        }
        if (!$production) {
            User::firstOrCreate(['email' => 'admin@foodie.com'], [
                'name' => 'Admin Foodie', 'role' => 'admin', 'password' => Hash::make('password'),
            ]);
        }

        // Buat 6 Meja Awal dengan Token Unik
        for ($i = 1; $i <= 6; $i++) {
            RestaurantTable::firstOrCreate(
                ['table_number' => (string) $i],
                [
                    'name' => 'Meja ' . $i,
                    // Token deterministik: setiap cold start serverless menghasilkan
                    // DB baru di /tmp, jadi token harus stabil agar QR standee
                    // yang sudah dicetak tetap berfungsi.
                    'token' => 'table_' . $i . '_artisankopi2026',
                    'is_active' => true,
                    'description' => 'Area Makan Meja ' . $i,
                ]
            );
        }

        // Buat Kategori
        $categories = [
            ['name' => 'Espresso', 'slug' => 'espresso', 'description' => 'Rich and bold espresso-based drinks crafted with precision.'],
            ['name' => 'Manual Brew', 'slug' => 'manual-brew', 'description' => 'Hand-crafted pour-over and filter coffee for the purist.'],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee', 'description' => 'Refreshing alternatives for those who prefer non-caffeinated beverages.'],
            ['name' => 'Coffee Beans', 'slug' => 'coffee-beans', 'description' => 'Premium single-origin and blended beans for home brewing.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // Buat Produk
        $products = [
            ['name' => 'Classic Americano', 'description' => 'Bold espresso diluted with hot water for a smooth, full-bodied cup.', 'price' => 28000, 'stock' => 50, 'category_id' => 1, 'is_bestseller' => true],
            ['name' => 'Caramel Latte', 'description' => 'Silky steamed milk meets rich espresso, sweetened with house-made caramel syrup.', 'price' => 35000, 'stock' => 50, 'category_id' => 1, 'is_bestseller' => true],
            ['name' => 'Vanilla Cappuccino', 'description' => 'A perfect balance of espresso, steamed milk, and thick foam with Madagascar vanilla.', 'price' => 33000, 'stock' => 40, 'category_id' => 1, 'is_bestseller' => true],
            ['name' => 'Hazelnut Mocha', 'description' => 'Rich chocolate meets nutty hazelnut in this indulgent espresso drink.', 'price' => 38000, 'stock' => 35, 'category_id' => 1, 'is_bestseller' => false],
            ['name' => 'Iced Spanish Latte', 'description' => 'A refreshing blend of espresso and sweetened condensed milk over ice.', 'price' => 32000, 'stock' => 45, 'category_id' => 1, 'is_bestseller' => true],
            ['name' => 'Double Shot Espresso', 'description' => 'Two shots of our signature espresso blend for the ultimate caffeine kick.', 'price' => 25000, 'stock' => 60, 'category_id' => 1, 'is_bestseller' => false],
            ['name' => 'V60 Ethiopia Yirgacheffe', 'description' => 'Light-bodied with floral and citrus notes via Hario V60.', 'price' => 35000, 'stock' => 30, 'category_id' => 2, 'is_bestseller' => true],
            ['name' => 'French Press Sumatra', 'description' => 'Full-bodied with earthy, herbal notes from the French Press method.', 'price' => 32000, 'stock' => 30, 'category_id' => 2, 'is_bestseller' => true],
            ['name' => 'Matcha Latte', 'description' => 'Premium ceremonial grade matcha whisked with steamed milk.', 'price' => 35000, 'stock' => 40, 'category_id' => 3, 'is_bestseller' => true],
            ['name' => 'Chocolate Frappe', 'description' => 'Blended Belgian chocolate with ice and whipped cream.', 'price' => 38000, 'stock' => 35, 'category_id' => 3, 'is_bestseller' => true],
            ['name' => 'Single Origin Gayo', 'description' => 'From the highlands of Aceh, complex fruity notes with wine-like body. 250g.', 'price' => 85000, 'stock' => 20, 'category_id' => 4, 'is_bestseller' => true],
            ['name' => 'Kopi Luwak 100g', 'description' => 'The world\'s most exclusive coffee. Smooth with caramel hints.', 'price' => 350000, 'stock' => 5, 'category_id' => 4, 'is_bestseller' => true],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                array_merge($product, [
                    'slug' => Str::slug($product['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
