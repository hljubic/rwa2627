<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_controller(): void
    {
        $this->get('/o-nama')->assertOk()->assertSee('Knjižnica');
        $this->get('/pozdrav/Ana<script>')->assertOk()
            ->assertSee('Pozdrav, Ana&lt;script&gt;!', false);
        $this->getJson('/info')->assertOk()->assertJsonPath('aplikacija', 'Knjižnica');
    }

    public function test_books_api(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/books')->assertOk()->assertJsonCount(5)
            ->assertJsonPath('0.title', 'Derviš i smrt')
            ->assertJsonPath('0.author.last_name', 'Selimović');
        $this->getJson('/api/books?search=avlija')->assertOk()->assertJsonCount(1);
        $this->getJson('/api/books/1')->assertOk()->assertJsonPath('author.last_name', 'Andrić');
        $this->getJson('/api/books/999')->assertNotFound();
        $this->getJson('/api/authors/1/books')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/user')->assertUnauthorized();

        $this->postJson('/api/books', ['title' => 'Bez autora'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['author_id', 'isbn', 'pages']);

        $this->postJson('/api/books', [
            'author_id' => 1, 'title' => 'Ex Ponto', 'isbn' => '9789530000006', 'pages' => 120,
        ])->assertCreated()->assertJsonPath('author.last_name', 'Andrić');

        $this->postJson('/api/books', [
            'author_id' => 1, 'title' => 'Duplikat', 'isbn' => '9789530000006', 'pages' => 120,
        ])->assertJsonValidationErrors('isbn');

        $this->putJson('/api/books/1', [])->assertStatus(405);
    }
}
