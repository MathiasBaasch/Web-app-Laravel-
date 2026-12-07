<x-Layout title="Show">
    <div class="beer-details">
        <div class="beer-info">
            <p>Information for the selected beer</p>

            <div id="beerInfo" data-beer-id="{{ $beerId }}" data-user-id="{{ auth()->id() }}">
                <p>Loading beer...</p>
            </div>

            <br>

            <div id="reviews">
                <h3>User Reviews</h3>
                <p>Loading reviews...</p>
            </div>

            <br>

            @auth
                <button type="button" id="deleteReview" style="display: none">Delete my review</button>
            @endauth

            <br>
            <a href="{{ route('beer.index') }}">All beers</a>
        </div>

        <div class="beer-image" id="beerImage"></div>
    </div>

    <form id="csrfForm" hidden>
        @csrf
    </form>
</x-Layout>
