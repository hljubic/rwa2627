@extends('layouts.app')

@section('title', 'Uređivanje knjige')

@section('content')
    <h1>Uređivanje: {{ $book->title }}</h1>

    <form method="POST" action="{{ route('books.update', $book) }}">
        @method('PUT')
        @include('books._form')
        <button type="submit">Spremi izmjene</button>
    </form>
@endsection
