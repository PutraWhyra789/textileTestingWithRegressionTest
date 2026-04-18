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
        User::factory()->create([
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'qc_technician',
            'password_hash' => 'password',
        ]);

        User::factory()->create([
            'full_name' => 'Lab Manager',
            'email' => 'manager@example.com',
            'role' => 'lab_manager',
            'password_hash' => 'password',
        ]);

        User::factory()->create([
            'full_name' => 'Researcher',
            'email' => 'researcher@example.com',
            'role' => 'researcher',
            'password_hash' => 'password',
        ]);

        $this->call(FabricClassificationSeeder::class);
    }
}
