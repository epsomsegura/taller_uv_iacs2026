<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Administrador',
                'password' => bcrypt('1234567890'),
            ]
        );
        $adminUser->assignRole('admin');

        $subUser1 = User::firstOrCreate(
            ['email' => 'sub1@demo.com'],
            [
                'name' => 'Usuario Sub 1',
                'password' => bcrypt('1234567890'),
            ]
        );
        $subUser1->assignRole('sub');

        $subUser2 = User::firstOrCreate(
            ['email' => 'sub2@demo.com'],
            [
                'name' => 'Usuario Sub 2',
                'password' => bcrypt('1234567890'),
            ]
        );
        $subUser2->assignRole('sub');
    }
}
