<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beer Base - New beer</title>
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
        <p>Add a review to the collection</p>
        <form method="POST" action="{{ route('beer.store') }}" enctype="multipart/form-data" >
            @csrf
            <label for="name">Beer name:</label>
            <input type="text" id="name" name="name" req>

            <label for="average_rating">Rating (0-5):</label>
            <input type="number" id="average_rating" name="average_rating" min="1" max="5">

            <label for="alc_percent">Alcohol percentage:</label>
            <input type="number" id="alc_percent" name="alc_percent" step="0.1">

            <label for="country">Country:</label>
            <input type="text" id="country" name="country">

            <label for="type">Beer type:</label>
            <select name="type" id="type">
                <option value="Pilsner">Pilsner</option>
                <option value="Lager">Lager</option>
                <option value="IPA">IPA</option>
                <option value="Stout">Stout</option>
                <option value="Ale">Ale</option>
                <option value="Other">Other</option>
            </select>

            <label for="pitching_type">Pitching type:</label>
            <select name="pitching_type" id="pitching_type">
                <option value="Bottomfermented">Bottomfermented</option>
                <option value="Topfermented">Topfermented</option>
                <option value="Spontaneouslyfermented">Spontaneouslyfermented</option>
            </select>

            <label for="image">Beer image:</label>
            <input type="file" id="image" name="image" accept="image/*">

            <button type="submit">Add beer</button>

            <div id="error"></div>
        </form>
    <footer>
        Beer base
    </footer>
</body>
</html>
