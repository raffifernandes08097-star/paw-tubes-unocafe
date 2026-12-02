<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        if (! app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function (): void {
            $branchId = $this->seedRow('branches', ['name' => 'Uno Cafe Demo'], [
                'address' => 'Alamat demo Uno Cafe',
                'phone' => '0000000000',
            ]);

            foreach (['owner' => 'Owner Demo', 'staff' => 'Staf Demo'] as $role => $name) {
                $this->seedRow('users', ['email' => $role.'@unocafe.test'], [
                    'name' => $name,
                    'role' => $role,
                    'branch_id' => $branchId,
                    'password' => Hash::make('UnoCafeDemo2026!'),
                ]);
            }

            if (Schema::hasTable('categories') && Schema::hasTable('menus')) {
                $catalog = [
                    'Es Krim' => ['Es Krim Vanila', 12000, 20],
                    'Kopi' => ['Es Kopi Susu', 18000, 25],
                    'Minuman Non-Kopi' => ['Cokelat Dingin', 16000, 20],
                    'Topping' => ['Topping Oreo', 3000, 30],
                ];

                foreach ($catalog as $category => [$name, $price, $quota]) {
                    $categoryId = $this->seedRow('categories', ['name' => $category], [
                        'description' => 'Kategori demo '.$category,
                    ]);

                    $this->seedRow('menus', ['category_id' => $categoryId, 'name' => $name], [
                        'price' => $price,
                        'image' => null,
                        'is_available' => true,
                        'daily_quota' => $quota,
                    ]);
                }
            }

            if (Schema::hasTable('ingredients')) {
                $ingredients = [
                    ['Susu UHT', 'ml', 2000, 500],
                    ['Cone Es Krim', 'pcs', 30, 10],
                    ['Bubuk Minuman', 'gram', 100, 150],
                ];

                foreach ($ingredients as [$name, $unit, $stock, $minimum]) {
                    $this->seedRow('ingredients', ['name' => $name], [
                        'unit' => $unit,
                        'current_stock' => $stock,
                        'minimum_stock' => $minimum,
                    ]);
                }
            }
        });
    }

    private function seedRow(string $table, array $key, array $values): int
    {
        $id = DB::table($table)->where($key)->value('id');

        if ($id !== null) {
            return (int) $id;
        }

        $time = now();

        return (int) DB::table($table)->insertGetId($key + $values + [
            'created_at' => $time,
            'updated_at' => $time,
        ]);
    }
}