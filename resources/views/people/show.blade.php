@extends('layouts.app')

@section('title', 'Person Details')

@section('content')
    <h1>{{ $person->name }}</h1>
    <p>Record #{{ $person->id }}</p>

    <dl>
        <dt><strong>ID</strong></dt>
        <dd>{{ $person->id }}</dd>

        <dt><strong>Name</strong></dt>
        <dd>{{ $person->name }}</dd>

        <dt><strong>Age</strong></dt>
        <dd>{{ $person->age }}</dd>

        <dt><strong>Email</strong></dt>
        <dd>{{ $person->email }}</dd>
    </dl>

    <p>
        <a href="{{ route('people.index') }}">&larr; Back to list</a> |
        <a href="{{ route('people.edit', $person) }}">Edit</a>
    </p>

    <form
        action="{{ route('people.destroy', $person) }}"
        method="POST"
        onsubmit="return confirm('Are you sure you want to delete {{ addslashes($person->name) }}?')"
    >
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endsection
