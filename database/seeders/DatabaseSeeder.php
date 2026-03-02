<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@blog.com',
            'password' => bcrypt('Admin123!'),
            'role' => 'admin',
        ]);

        // Categories
        $categories = ['Ciencia Ficción', 'Drama', 'Thriller', 'Comedia', 'Terror', 'Acción'];
        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }
    }
}
