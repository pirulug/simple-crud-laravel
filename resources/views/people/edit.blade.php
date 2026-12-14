@extends('layouts.app')

@section('title', 'Edit Person')

@section('content')
    <h1>Edit Person #{{ $person->id }}</h1>
    <p>Update the fields below and save your changes.</p>

    {{--
        Submits the update to people.update for the resolved $person model.
        @method('PUT') instructs Laravel to handle this POST request as an HTTP PUT request.
    --}}
    <form action="{{ route('people.update', $person) }}" method="POST">
        @csrf
        @method('PUT')

        @include('people._form', ['person' => $person])

        <br>

        <div>
            <button type="submit">Update Person</button>
            <a href="{{ route('people.index') }}">Cancel</a>
        </div>
    </form>
@endsection
