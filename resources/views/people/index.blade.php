@extends('layouts.app')

@section('title', 'People List')

@section('content')
    <h1>People</h1>
    <p>Manage records stored in the <code>person</code> table.</p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{--
                @forelse loops through the paginated $people collection and automatically
                renders the @empty block when there are no records yet.
            --}}
            @forelse ($people as $person)
                <tr>
                    <td>{{ $person->id }}</td>
                    <td>{{ $person->name }}</td>
                    <td>{{ $person->age }}</td>
                    <td>{{ $person->email }}</td>
                    <td style="display: flex; gap: 10px;">
                        <a href="{{ route('people.show', $person) }}">View</a> |
                        <a href="{{ route('people.edit', $person) }}">Edit</a> |

                        {{--
                            HTML forms only support GET and POST.
                            @method('DELETE') tells Laravel to treat this POST request as HTTP DELETE,
                            and @csrf adds the required CSRF protection token.
                        --}}
                        <form
                            action="{{ route('people.destroy', $person) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete {{ addslashes($person->name) }}?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        No people registered yet.
                        <a href="{{ route('people.create') }}">Create the first one</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Plain HTML pagination links using Laravel's paginator helpers --}}
    @if ($people->hasPages())
        <nav>
            <p>
                @if ($people->onFirstPage())
                    <span>&larr; Previous</span>
                @else
                    <a href="{{ $people->previousPageUrl() }}">&larr; Previous</a>
                @endif

                | Page {{ $people->currentPage() }} of {{ $people->lastPage() }} |

                @if ($people->hasMorePages())
                    <a href="{{ $people->nextPageUrl() }}">Next &rarr;</a>
                @else
                    <span>Next &rarr;</span>
                @endif
            </p>
        </nav>
    @endif
@endsection
