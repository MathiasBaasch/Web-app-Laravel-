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
    <p>Add a review to the collection</p>
    <form id="createForm">
        <label for="name">Beer name:</label>
        <input type="text" id="name" name="name">

        <label for="rating">Rating:</label>
        <input type="number" id="rating" name="rating" min="1" max="5">

        <label for="alcohol">Alcohol percentage:</label>
        <input type="number" id="alcohol" name="alcohol" step="0.1">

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

        <label for="pitching">Pitching type:</label>
        <select name="pitching" id="pitching">
            <option value="Bottomfermented">Bottom-fermented</option>
            <option value="Topfermented">Top-fermented</option>
            <option value="Spontaneouslyfermented">Spontaneously-fermented</option>
        </select>

        <button type="submit">Add beer</button>

        <div id="error"></div>

        <br><br>
        <p>Beers you have reviewed</p>

    <table id="table">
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
    </form>
    <footer>
        Beer base
    </footer>
</body>
</html>