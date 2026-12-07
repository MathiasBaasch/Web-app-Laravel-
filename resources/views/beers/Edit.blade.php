<x-Layout title="Edit Beer">

    <h2>Edit beer</h2>

    <div id="error"></div>
    <div id="success"></div>

    <form id="updateBeerForm">
        @csrf

        <p>Beer: {{ $beer->name }}</p>

        <label for="rating">Your rating (1-5):</label>
        <input
            type="number"
            id="rating"
            name="rating"
            min="1"
            max="5"
            step="0.5"
            value="{{ old('rating', $review->rating) }}"
            required
        >

        <button type="submit">Save changes</button>
    </form>

    <div id="beerId" data-beer-id="{{ $beerId }}"></div>

</x-Layout>
