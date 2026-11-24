@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name)

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

    <p>
        Godina rođenja: {{ $author->birth_year ?? 'nepoznata' }}<br>
        E-mail: {{ $author->email ?? '–' }}<br>
        Status: {{ $author->is_active ? 'aktivan' : 'neaktivan' }}
    </p>

    @if ($author->bio)
        <p>{{ $author->bio }}</p>
    @endif

    <h2>Knjige</h2>
    <ul>
        @forelse ($author->books as $book)
            <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
        @empty
            <li>Autor još nema knjiga.</li>
        @endforelse
    </ul>

    <p><a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a></p>

    <form method="POST" action="{{ route('authors.destroy', $author) }}"
          onsubmit="return confirm('Želite li obrisati ovog autora?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="secondary">Obriši autora</button>
    </form>
@endsection
