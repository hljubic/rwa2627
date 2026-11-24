<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('author')->latest()->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $book = new Book(['language' => 'hr', 'copies' => 1, 'is_available' => true]);
        $authors = Author::orderBy('last_name')->get();

        return view('books.create', compact('book', 'authors'));
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Knjiga je dodana.');
    }

    public function show(Book $book)
    {
        $book->load('author');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $authors = Author::orderBy('last_name')->get();

        return view('books.edit', compact('book', 'authors'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.show', $book)
            ->with('success', 'Promjene su spremljene.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Knjiga je obrisana.');
    }
}
