<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beer Base</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <script src="{{ asset('js/script.js') }}" defer></script>
</head>
<body>
    <header id="topmenu">
        <h1>Welcome to Beer Base</h1>
        
    </header>
    <nav id="mainmenu">
        <ul>
            <a href="{{ route('beer.index') }}">All beers</a>
            <a href="{{ route('beer.create') }}">New beer</a>
            <a href="{{ route('beer.mybeers') }}">My beers</a>
            <a href="{{ route('beer.login') }}">
                <button>Sign in</button>
            </a>
        </ul>
    </nav>
    <p>Information for the selected beer</p>
    <footer>
        Beer base
    </footer>
</body>
</html>