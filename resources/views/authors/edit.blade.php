@extends('layouts.app')

@section('title', 'Uređivanje autora')

@section('content')
    <h1>Uređivanje: {{ $author->first_name }} {{ $author->last_name }}</h1>

    <form method="POST" action="{{ route('authors.update', $author) }}">
        @method('PUT')
        @include('authors._form')
        <button type="submit">Spremi izmjene</button>
    </form>
@endsection
