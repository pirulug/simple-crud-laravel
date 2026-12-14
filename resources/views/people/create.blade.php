@extends('layouts.app')

@section('title', 'New Person')

@section('content')
    <h1>Create Person</h1>
    <p>Fill out the fields below to insert a new row into the <code>person</code> table.</p>

    {{--
        Submits a POST request to the named route people.store.
        @csrf adds the hidden token required by Laravel to prevent Cross-Site Request Forgery.
    --}}
    <form action="{{ route('people.store') }}" method="POST">
        @csrf

        @include('people._form')

        <br>

        <div>
            <button type="submit">Save Person</button>
            <a href="{{ route('people.index') }}">Cancel</a>
        </div>
    </form>
@endsection
