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
            <form method="POST" action="{{ route('beer.destroy', $beer->id) }}">
                @csrf
                @method('DELETE')
                <button id="deleteButton" type="submit" onclick="return confirm('Are you sure you want to delete this beer?')">Delete beer</button>
            </form>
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

    <form method="POST" action="{{ route('beer.destroy', $beer->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure you want to delete this beer?')">Delete beer</button>
    </form>

    <a href="{{ route('beer.index') }}">All beers</a>

    <footer>
        Beer base
    </footer>
</body>
</html>
