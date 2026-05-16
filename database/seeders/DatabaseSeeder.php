<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@bookstore.test'],
            [
                'name' => 'Admin BookStore',
                'is_admin' => true,
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@bookstore.test'],
            [
                'name' => 'User Demo',
                'is_admin' => false,
                'password' => Hash::make('password'),
            ]
        );

        $categories = collect(['Novel', 'Teknologi', 'Bisnis', 'Anak'])->map(function ($name) {
            return Category::firstOrCreate(['name' => $name]);
        });

        if (Book::count() === 0) {
            foreach ($categories as $index => $category) {
                Book::create([
                    'category_id' => $category->id,
                    'title' => 'Sample Book ' . ($index + 1),
                    'author' => 'Author ' . ($index + 1),
                    'description' => 'Contoh deskripsi buku untuk demo aplikasi BookStore.',
                    'price' => 50000 + ($index * 10000),
                    'stock' => 10 + $index,
                ]);
            }
        }
    }
}
