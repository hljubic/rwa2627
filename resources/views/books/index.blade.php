@extends('layouts.app')

@section('title', 'Knjige')

@section('content')
    <h1>Knjige</h1>

    <p><a href="{{ route('books.create') }}" role="button">+ Nova knjiga</a></p>

    <table>
        <thead>
            <tr>
                <th>Naslov</th>
                <th>Autor</th>
                <th>Jezik</th>
                <th>Stranica</th>
                <th>Primjeraka</th>
                <th>Dostupna</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author?->last_name ?? '–' }}</td>
                    <td>{{ strtoupper($book->language) }}</td>
                    <td>{{ $book->pages }}</td>
                    <td>{{ $book->copies }}</td>
                    <td>{{ $book->is_available ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Još nema knjiga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
