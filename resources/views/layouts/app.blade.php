{{--
    Base application layout.
    All CRUD views extend this layout using @extends('layouts.app')
    and inject their specific markup into @section('content').
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Person CRUD')</title>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('people.index') }}">Person CRUD</a> |
            <a href="{{ route('people.create') }}">New Person</a>
        </nav>
        <hr>
    </header>

    <main>
        {{--
            Session flash message:
            When the controller calls ->with('status', '...'), Blade displays it once here.
        --}}
        @if (session('status'))
            <p><strong>{{ session('status') }}</strong></p>
        @endif

        {{-- Child views render their main content inside this section --}}
        @yield('content')
    </main>
</body>
</html>
