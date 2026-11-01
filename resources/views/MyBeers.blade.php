<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beer Base - My beers</title>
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
        <p>Beers you have reviewed</p>
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Your rating</th>
                <th>Alc. percent</th>
                <th>Country</th>
                <th>Type</th>
                <th>Pitching type</th>
            </tr>
            </thead>

            <tbody>
            <tr>
                <td>Grøn Tuborg</td>
                <td>5</td>
                <td>4.6</td>
                <td>Denmark</td>
                <td>Pilsner</td>
                <td>Bottom-fermented</td>
                <td>
                    <a href="Edit.Html">
                        <button>Edit</button>
                    </a>

                    <button>Delete</button>
                </td>
            </tr>

            <tr>
                <td>Guinness</td>
                <td>1</td>
                <td>4.2</td>
                <td>Ireland</td>
                <td>Stout</td>
                <td>Top-fermented</td>
                <Td>
                    <button>Edit</button>
                    <button>Delete</button>
                </Td>
            </tr>
            </tbody>
        </table>
    <footer>
        Beer base
    </footer>
</body>
</html>
