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


            //  Student::create(['name' => 'John Doe', 'email' => 'john@example.com', 'status' => 'pending']);
            //  Student::create(['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'status' => 'approved']);
            //  Student::create(['name' => 'Michael Chen', 'email' => 'michael@example.com', 'status' => 'rejected']);

        // Yahan aap apne seeders ko call karte ho
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
