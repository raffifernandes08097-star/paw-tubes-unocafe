<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class UnoCafeMenuSeeder extends Seeder
{
    public function run(): void
    {
        // Format: nama => [harga, tersedia]. Minuman memakai harga Regular.
        $menus = [
            'Milk Series' => [
                'Taro' => [14000, false], // harga Regular belum terbaca, cek dulu
                'Brown Sugar Milktea' => [17000, true],
                'Bubble Gum' => [18000, true],
                'Avocado Choco & Cream' => [18000, true],
                'Red Velvet' => [17000, true],
                'Vanila Oreo' => [15000, true],
                'Vanila Cookies & Cream' => [19000, true],
                'Matcha Frappe' => [19000, false],
                'Green Tea Latte' => [11000, true],
                'Thai Tea Latte' => [11000, true],
            ],
            'Choco Series' => [
                'Milo & Cream' => [17000, true],
                'Hazelnut Choco Milktea' => [15000, false],
                'Choco Oreo & Cream' => [19000, true],
                'Choco Oreo' => [15000, true],
                'Milo Choco Lava' => [15000, true],
                'Choco Hazelnut' => [15000, true],
            ],
            'Tea, Yakult & Smoothies' => [
                'Lemon Tea' => [11000, true],
                'Lychee Tea' => [11000, true],
                'Yellow Sunset' => [11000, true],
                'Mango Yakult' => [13000, false],   // hanya ukuran L
                'Lychee Yakult' => [13000, true],   // hanya ukuran L
                'Grape Yakult' => [13000, true],    // hanya ukuran L
                'Strawberry Smoothies' => [18000, true],
                'Strawberry Yoghurt Smoothies' => [18000, false],
                'Mango Smoothies' => [18000, false],
            ],
            'Es Krim' => [
                'Cone' => [5000, true],
                'Waffle Cone' => [8000, false],
                'Sundae Coklat' => [12000, true],
                'Sundae Strawberry' => [12000, true],
                'Sundae Milo' => [12000, true],
                'Sundae Oreo' => [12000, true],
                'Sundae Boba' => [17000, true],
            ],
        ];

        foreach ($menus as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($items as $name => [$price, $available]) {
                // firstOrCreate: aman dijalankan ulang, data yang sudah diedit tidak ditimpa
                Menu::firstOrCreate(['name' => $name], [
                    'category_id' => $category->id,
                    'price' => $price,
                    'daily_quota' => $available ? 20 : 0,
                    'is_available' => $available,
                ]);
            }
        }
    }
}
