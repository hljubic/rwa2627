<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $books = Book::with('author')->orderBy('title');

        if ($request->filled('search')) {
            $books->where('title', 'like', '%' . $request->search . '%');
        }

        return $books->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'author_id' => 'required|exists:authors,id',
            'title' => 'required|string|max:255',
            'isbn' => 'required|digits:13|unique:books,isbn',
            'pages' => 'required|integer|min:1',
            'language' => 'sometimes|string|size:2',
        ]);

        $book = Book::create($data);

        return response()->json($book->load('author'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return $book->load('author');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }
}
