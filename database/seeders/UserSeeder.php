<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin (Super User)
        $superuser = new User();
        $superuser->name = 'System Administrator';
        $superuser->email = 'admin@email.com';
        $superuser->user_role_id = 1;
        $superuser->password = Hash::make('malik005');
        $superuser->save();

        // Staff with TowSwift privilege
        $staff = new User;
        $staff->name = 'Tow Swift';
        $staff->email = 'towswift@email.com';
        $staff->user_role_id = 2;
        $staff->password = Hash::make('malik005');
        $staff->save();

        // Staff with MedSwift privilege
        $staff = new User;
        $staff->name = 'Medi Swift';
        $staff->email = 'mediswift@email.com';
        $staff->user_role_id = 3;
        $staff->password = Hash::make('malik005');
        $staff->save();
    }
}
