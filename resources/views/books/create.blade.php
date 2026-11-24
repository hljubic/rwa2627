@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <h1>Nova knjiga</h1>

    <form method="POST" action="{{ route('books.store') }}">
        @include('books._form')
        <button type="submit">Spremi</button>
    </form>
@endsection
