<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(
            ['name' => 'Uno Cafe Pusat'],
            [
                'address' => 'Jl. Raya Utama No. 12, Jakarta',
                'phone' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@unocafe.id'],
            [
                'branch_id' => $branch->id,
                'name' => 'Owner Uno Cafe',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir1@unocafe.id'],
            [
                'branch_id' => $branch->id,
                'name' => 'Kasir Shift Pagi',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );
    }
}