<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('books')->orderBy('last_name')->get();

        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        $author = new Author(['is_active' => true]);

        return view('authors.create', compact('author'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', 'unique:authors,email'],
            'birth_year' => ['nullable', 'integer', 'between:1000,' . date('Y')],
            'bio' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $author = Author::create($validated);

        return redirect()->route('authors.show', $author)
            ->with('success', 'Autor je dodan.');
    }

    public function show(Author $author)
    {
        $author->load('books');

        return view('authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('authors', 'email')->ignore($author)],
            'birth_year' => ['nullable', 'integer', 'between:1000,' . date('Y')],
            'bio' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $author->update($validated);

        return redirect()->route('authors.show', $author)
            ->with('success', 'Promjene su spremljene.');
    }

    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')
            ->with('success', 'Autor je obrisan.');
    }
}
