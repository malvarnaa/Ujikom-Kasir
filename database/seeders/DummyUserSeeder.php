<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            [
                'name' => 'Admin',
                'jk' => 'Perempuan',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('12345678')
            ],

            [
                'name' => 'Kasir',
                'jk' => 'Laki - laki',
                'email' => 'kasir@gmail.com',
                'role' => 'kasir',
                'password' => bcrypt('12345678')
            ],

            [
                'name' => 'Owner',
                'jk' => 'Perempuan',
                'email' => 'owner@gmail.com',
                'role' => 'owner',
                'password' => bcrypt('12345678')
            ],
        ];

        foreach($userData as $key => $val) {
            User::create($val);
        }
    }
}
