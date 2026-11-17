<?php

namespace Database\Seeders;

use App\Models\Author;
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
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $andric = Author::create(['first_name' => 'Ivo', 'last_name' => 'Andrić', 'birth_year' => 1892]);
        $mesa = Author::create(['first_name' => 'Meša', 'last_name' => 'Selimović', 'birth_year' => 1910]);
        $krleza = Author::create(['first_name' => 'Miroslav', 'last_name' => 'Krleža', 'birth_year' => 1893]);

        $andric->books()->create(['title' => 'Na Drini ćuprija', 'isbn' => '9789530000001', 'pages' => 368, 'published_at' => '1945-03-01']);
        $andric->books()->create(['title' => 'Prokleta avlija', 'isbn' => '9789530000002', 'pages' => 140, 'published_at' => '1954-01-01']);
        $mesa->books()->create(['title' => 'Derviš i smrt', 'isbn' => '9789530000003', 'pages' => 420, 'published_at' => '1966-01-01']);
        $mesa->books()->create(['title' => 'Tvrđava', 'isbn' => '9789530000004', 'pages' => 430, 'published_at' => '1970-01-01']);
        $krleza->books()->create(['title' => 'Povratak Filipa Latinovicza', 'isbn' => '9789530000005', 'pages' => 280, 'published_at' => '1932-01-01']);
    }
}