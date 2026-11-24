@extends('layouts.app')

@section('title', 'Autori')

@section('content')
    <h1>Autori</h1>

    <p><a href="{{ route('authors.create') }}" role="button">+ Novi autor</a></p>

    <table>
        <thead>
            <tr>
                <th>Ime i prezime</th>
                <th>Godina rođenja</th>
                <th>Broj knjiga</th>
                <th>Aktivan</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <td>
                        <a href="{{ route('authors.show', $author) }}">
                            {{ $author->first_name }} {{ $author->last_name }}
                        </a>
                    </td>
                    <td>{{ $author->birth_year ?? '–' }}</td>
                    <td>{{ $author->books_count }}</td>
                    <td>{{ $author->is_active ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Još nema autora.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
