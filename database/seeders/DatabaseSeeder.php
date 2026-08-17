<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
    {
        // User::factory(10)->create();

        // Seed the default admin account (student_id: admin / password: admin123)
        // and a sample voter so both login paths are ready to use.
        $this->call(AdminSeeder::class);
    }
}
