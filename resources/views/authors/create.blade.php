@extends('layouts.app')

@section('title', 'Novi autor')

@section('content')
    <h1>Novi autor</h1>

    <form method="POST" action="{{ route('authors.store') }}">
        @include('authors._form')
        <button type="submit">Spremi</button>
    </form>
@endsection
