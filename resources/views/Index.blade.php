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
    <p>All beers reviewed by users</p>
    <table id="table">
        <thead>
                <tr>
                    <th>Name</th>
                    <th>Avg. rating</th>
                    <th>Alc. percent</th>
                    <th>Country</th>
                    <th>Type</th>
                    <th>Pitching type</th>
                </tr>
        </thead>

        <tbody>
            @foreach ($beers as $beer)
                <tr>
                    <td>{{ $beer->name }}</td>
                    <td>{{ $beer->average_rating}}</td>
                    <td>{{ $beer->alc_percent}}</td>
                    <td>{{ $beer->country}}</td>
                    <td>{{ $beer->type}}</td>
                    <td>{{ $beer->pitching_type}}</td>
                    <td>
                         <a href="{{ route('beer.show', $beer->id) }}">
                            <button>Show</button>
                         </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Beer base
    </footer>
</body>
</html>
