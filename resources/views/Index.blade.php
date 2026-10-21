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
            <tr>
            <td>Grøn Tuborg</td>
            <td>5</td>
            <td>4.6</td>
            <td>Denmark</td>
            <td>Pilsner</td>
            <td>Bottom-fermented</td>
            <td>
                <button>Show</button>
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
                <button>Show</button>
            </Td>
        </tr>
        </tbody>
        
        
    </table>

    <footer>
        Beer base
    </footer>
</body>
</html>