<x-Layout title="Show">
    <div class="beer-details">
        <div class="beer-info">
            <p>Information for the selected beer</p>

            <div id="beerInfo" data-beer-id="{{ $beerId }}">
                <p>Loading beer...</p>
            </div>

            <br>
            <br>
            <br>

            @auth
                <button type="button" id="deleteBeer">Delete this beer</button>
            @endauth
            <br>
            <a href="{{ route('beer.index') }}">All beers</a>
        </div>

        <div class="beer-image" id="beerImage"></div>
    </div>
</x-Layout>
