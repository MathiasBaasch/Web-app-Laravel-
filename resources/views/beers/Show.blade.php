<x-Layout title="Show">
    <div class="beer-details">
        <div class="beer-info">
            <p>Information for the selected beer</p>
            <h2>{{ $beer->name }}</h2>
            <p>Average rating: {{ $beer->average_rating }}</p>
            <p>Alcohol percent: {{ $beer->alc_percent }}%</p>
            <p>Country: {{ $beer->country }}</p>
            <p>Type: {{ $beer->type }}</p>
            <p>Pitching type: {{  $beer->pitching_type }}</p>

            <br>
            <br>
            <br>
            @auth
                <form method="POST" action="{{ route('beer.destroy', $beer->id) }}">
                    @csrf
                    @method('DELETE')
                    <button id="deleteButton" type="submit" onclick="return confirm('Are you sure you want to delete this beer?')">Delete beer</button>
                </form>
            @endauth
            <br>
            <button>
                <a href="{{ route('beer.index') }}">All beers</a>
            </button>
        </div>

        <div class="beer-image">
            @if ($beer->image_path)
                <img
                    src="{{ asset('storage/' . $beer->image_path) }}"
                    alt="{{ $beer->name }}"
                >
            @endif
        </div>
    </div>
</x-Layout>
