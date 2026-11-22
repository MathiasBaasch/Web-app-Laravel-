<x-layout title="All Beers">
    <p>All beers reviewed by users</p>
    <button id="reloadJsonBeers">Reload Beers</button>

    <div id="jsonBeerList">
        <table>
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
    </div>
</x-layout>
