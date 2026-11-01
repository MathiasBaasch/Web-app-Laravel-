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
    <div class="beer-details">
        <div class="beer-info">
            <p>Information for the selected beer</p>
            <h2>{{ $beer->name }}</h2>
            <p>Average rating: {{ $beer->average_rating }}</p>
            <p>Alcohol percent: {{ $beer->alc_percent }}%</p>
            <p>Country: {{ $beer->country }}</p>
            <p>Type: {{ $beer->type }}</p>
            <p>Pitching type: {{  $beer->pitching_type }}</p>

            <br>
            <br>
            <br>
            @auth
                <form method="POST" action="{{ route('beer.destroy', $beer->id) }}">
                    @csrf
                    @method('DELETE')
                    <button id="deleteButton" type="submit" onclick="return confirm('Are you sure you want to delete this beer?')">Delete beer</button>
                </form>
            @endauth
            <br>
            <button>
                <a href="{{ route('beer.index') }}">All beers</a>
            </button>
        </div>

        <div class="beer-image">
            @if ($beer->image_path)
                <img
                    src="{{ asset('storage/' . $beer->image_path) }}"
                    alt="{{ $beer->name }}"
                >
            @endif
        </div>
    </div>

    <footer>
        Beer base
    </footer>
</body>
</html>
