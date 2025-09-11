<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Yahan aap apne seeders ko call karte ho
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
