<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'first_name' => 'islam',
            'last_name' => 'ahmed',
            'email'      => 'test@example.com',
        ]);
        $this->call([
            AdminSeeder::class,
            \Database\Seeders\ERP\ERPDatabaseSeeder::class,
        ]);
    }
}
