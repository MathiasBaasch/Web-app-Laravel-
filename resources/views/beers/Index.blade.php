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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="beerTableBody">
            </tbody>
        </table>
    </div>
</x-layout>
