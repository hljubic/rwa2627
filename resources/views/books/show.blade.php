@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->subtitle)
        <p><em>{{ $book->subtitle }}</em></p>
    @endif

    <p>
        Autor:
        @if ($book->author)
            <a href="{{ route('authors.show', $book->author) }}">
                {{ $book->author->first_name }} {{ $book->author->last_name }}
            </a>
        @else
            nepoznat
        @endif
        <br>
        ISBN: {{ $book->isbn }}<br>
        Jezik: {{ strtoupper($book->language) }}<br>
        Stranica: {{ $book->pages }}, primjeraka: {{ $book->copies }}<br>
        Objavljena: {{ $book->published_at?->format('d.m.Y. H:i') ?? 'nepoznato' }}<br>
        Dostupna za posudbu: {{ $book->is_available ? 'da' : 'ne' }}
    </p>

    <p><a href="{{ route('books.edit', $book) }}" role="button">Uredi</a></p>

    <form method="POST" action="{{ route('books.destroy', $book) }}"
          onsubmit="return confirm('Želite li obrisati ovu knjigu?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="secondary">Obriši knjigu</button>
    </form>
@endsection
