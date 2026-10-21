<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beer Base - Sign in</title>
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
    
    <main>
        <h2>Sign in</h2>
        <form>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">

            <button type="submit">Sign in</button>
        </form>

        <h2>Create account</h2>
        <form>
            <label for="new-name">Name:</label>
            <input type="text" name="name" id="new-name">

            <label for="new-email">Email:</label>
            <input type="email" name="email" id="new-email">

            <label for="new-password">Password:</label>
            <input type="password" name="password" id="new-password">

            <button type="submit">Create account</button>
        </form>
    </main>

    <footer>
        Beer base
    </footer>
</body>
</html>