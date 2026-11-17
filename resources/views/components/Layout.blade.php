<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Beer Base' }}</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script src="{{ asset('js/script.js') }}" defer></script>
</head>
<body>
<header id="topmenu">
    <h1>Welcome to Beer Base</h1>
    @auth
        <p>Hello, {{ auth()->user()->name }}</p>
    @endauth
</header>
<nav id="mainmenu">
    <ul>
        <a href="{{ route('beer.index') }}">All beers</a>
        <a href="{{ route('beer.create') }}">New beer</a>
        <a href="{{ route('beer.mybeers') }}">My beers</a>
        @guest
            <a href="{{ route('login') }}">
                <button>Sign in</button>
            </a>
        @endguest
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        @endauth
    </ul>
</nav>

<main>
{{ $slot }}
</main>

<footer>
    Beer base
</footer>
</body>
</html>
