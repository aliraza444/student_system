<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        Admin::create([
            'name' => 'Super Admin',
            'email' => 'alirazaqadri@gmail.com',
            'password' => bcrypt('ali786'),
        ]);
    }


}
