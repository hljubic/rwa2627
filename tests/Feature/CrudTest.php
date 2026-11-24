<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_crud(): void
    {
        $this->get('/')->assertRedirect('/books');
        $this->get('/authors')->assertOk()->assertSee('Još nema autora');
        $this->get('/authors/create')->assertOk()->assertSee('name="is_active" value="1" checked', false);

        // validation errors (English default messages)
        $this->from('/authors/create')->post('/authors', ['is_active' => '0'])
            ->assertRedirect('/authors/create')
            ->assertSessionHasErrors(['first_name', 'last_name']);

        $r = $this->post('/authors', [
            'first_name' => 'Ivo', 'last_name' => 'Andrić', 'email' => 'ivo@example.com',
            'birth_year' => '1892', 'bio' => '<script>alert(1)</script>', 'is_active' => '1',
        ]);
        $a = Author::first();
        $r->assertRedirect("/authors/{$a->id}")->assertSessionHas('success', 'Autor je dodan.');
        $this->assertTrue($a->is_active);
        $this->get("/authors/{$a->id}")->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        // duplicate email on another author
        $this->post('/authors', ['first_name' => 'X', 'last_name' => 'Y', 'email' => 'ivo@example.com', 'is_active' => '1'])
            ->assertSessionHasErrors('email');

        $this->flushSession();
        // update keeps own email (ignore), unchecks is_active
        $this->get("/authors/{$a->id}/edit")->assertOk()->assertSee('value="Andrić"', false);
        $this->put("/authors/{$a->id}", [
            'first_name' => 'Ivo', 'last_name' => 'Andrić', 'email' => 'ivo@example.com',
            'birth_year' => '1892', 'bio' => '', 'is_active' => '0',
        ])->assertRedirect("/authors/{$a->id}")->assertSessionHasNoErrors();
        $this->assertFalse($a->fresh()->is_active);
        $this->assertNull($a->fresh()->bio);

        $this->put("/authors/{$a->id}", ['first_name' => 'Ivo', 'last_name' => 'A', 'birth_year' => '3000', 'is_active' => '1'])
            ->assertSessionHasErrors('birth_year');

        $this->delete("/authors/{$a->id}")->assertRedirect('/authors')->assertSessionHas('success');
        $this->assertSoftDeleted($a);
        $this->get("/authors/{$a->id}")->assertNotFound();
    }

    public function test_book_crud(): void
    {
        $a = Author::create(['first_name' => 'Meša', 'last_name' => 'Selimović']);
        $gone = Author::create(['first_name' => 'Old', 'last_name' => 'Gone']);
        $gone->delete();

        $this->get('/books')->assertOk()->assertSee('Još nema knjiga');
        $this->get('/books/create')->assertOk()->assertSee('Selimović, Meša')->assertDontSee('Gone')
            ->assertSee('<option value="hr" selected', false);

        $this->post('/books', ['is_available' => '0', 'language' => 'xx'])
            ->assertSessionHasErrors([
                'author_id' => 'Polje autor je obavezno.',
                'title' => 'Polje naslov je obavezno.',
                'isbn' => 'Polje ISBN je obavezno.',
                'language' => 'Odabrani jezik nije dopušten.',
                'pages' => 'Polje broj stranica je obavezno.',
            ]);

        $this->post('/books', ['author_id' => $gone->id, 'title' => 'T', 'isbn' => '123', 'language' => 'hr',
            'pages' => '0', 'copies' => '300', 'is_available' => '1', 'published_at' => 'nije datum'])
            ->assertSessionHasErrors([
                'author_id' => 'Odabrani autor ne postoji.',
                'isbn' => 'ISBN mora imati točno 13 znamenki.',
                'pages' => 'Polje broj stranica mora biti najmanje 1.',
                'copies' => 'Polje broj primjeraka mora biti između 1 i 255.',
                'published_at' => 'Polje datum objave nije ispravan datum.',
            ]);

        $r = $this->post('/books', ['author_id' => $a->id, 'title' => 'Derviš i smrt', 'subtitle' => '',
            'isbn' => '9789530000002', 'language' => 'bs', 'pages' => '420', 'copies' => '3',
            'is_available' => '1', 'published_at' => '1966-05-10T09:30']);
        $b = Book::first();
        $r->assertRedirect("/books/{$b->id}")->assertSessionHasNoErrors();
        $this->assertSame('1966-05-10 09:30', $b->published_at->format('Y-m-d H:i'));
        $this->assertNull($b->subtitle);

        $this->get("/books/{$b->id}")->assertOk()->assertSee('10.05.1966. 09:30')->assertSee('BS');
        $this->get('/books')->assertOk()->assertSee('Derviš i smrt')->assertSee('Selimović');
        $this->get("/books/{$b->id}/edit")->assertOk()
            ->assertSee('value="1966-05-10T09:30"', false)
            ->assertSee('<option value="bs" selected', false);
        $this->get("/authors/{$a->id}")->assertSee('Derviš i smrt');

        // duplicate isbn on create, but own isbn ok on update
        $this->post('/books', ['author_id' => $a->id, 'title' => 'X', 'isbn' => '9789530000002', 'language' => 'hr',
            'pages' => '1', 'copies' => '1', 'is_available' => '1'])
            ->assertSessionHasErrors(['isbn' => 'Knjiga s tim ISBN-om već postoji.']);
        $this->put("/books/{$b->id}", ['author_id' => $a->id, 'title' => 'Derviš i smrt', 'isbn' => '9789530000002',
            'language' => 'bs', 'pages' => '421', 'copies' => '2', 'is_available' => '0', 'published_at' => ''])
            ->assertSessionHasNoErrors();
        $b->refresh();
        $this->assertSame(421, $b->pages);
        $this->assertFalse($b->is_available);
        $this->assertNull($b->published_at);

        // author soft deleted -> book page still works
        $a->delete();
        $this->get("/books/{$b->id}")->assertOk()->assertSee('nepoznat');
        $this->get('/books')->assertOk();

        $this->delete("/books/{$b->id}")->assertRedirect('/books');
        $this->assertSoftDeleted($b);
    }
}
