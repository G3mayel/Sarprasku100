<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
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
        // Siswa Test User
        User::factory()->create([
            'nisn' => '1234567890',
            'full_name' => 'Test Siswa',
            'password' => bcrypt('password'),
            'class' => 'XII RPL 2',
            'level' => 'student',
        ]);

        // Admin Test User
        User::factory()->create([
            'full_name' => 'Test Admin',
            'username' => 'admin_test',
            'password' => bcrypt('password'),
            'class' => null,
            'level' => 'admin',
        ]);

        Category::factory()->create([
            'category_name' => 'Ruangan kotor',
            'category_desc' => 'Ni ruangan kotor amat dah'
        ]);

        Category::factory()->create([
            'category_name' => 'Fasilitas rusak',
            'category_desc' => 'Ni apaan si kok rusak gini'
        ]);
    }
}
