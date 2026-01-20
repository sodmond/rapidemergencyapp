<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UserRole::insert([
            ['title' => 'superuser', 'description' => 'Admin with all privileges'],
            ['title' => 'towswift', 'description' => 'Staff with TowSwift privilege'],
            ['title' => 'medswift', 'description' => 'Staff with MedSwift privilege'],
        ]);
    }
}
