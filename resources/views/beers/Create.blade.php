<x-Layout title="New Beer">
    <p>Add a review to the collection</p>
    <form id="createBeerForm" enctype="multipart/form-data" >
        @csrf

        <label for="beer_id">Choose a beer:</label>
        <select name="beer_id" id="beer_id" required>
            <option value="">Choose a beer</option>
            @foreach($beers as $beer)
                <option value="{{ $beer->id }}">{{ $beer->name }}</option>
            @endforeach
            <option value="new">Add a new beer</option>
        </select>

        <div id="newBeerFields" style="display: none">
            <label for="name">Beer name:</label>
            <input type="text" id="name" name="name">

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
        </div>

        <label for="rating">Rating (1-5):</label>
        <input type="number" id="rating" name="rating" min="1" max="5" step="0.5">

        <button type="submit">Add beer</button>

        <div id="error"></div>
        <div id="success"></div>
    </form>
</x-Layout>
