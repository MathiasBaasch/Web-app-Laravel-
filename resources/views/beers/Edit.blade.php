<x-Layout title="Edit Beer">

    <h2>Edit beer</h2>

    <div id="error"></div>
    <div id="success"></div>

    <form id="updateBeerForm">
        @csrf

        <label for="name">Beer name:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $beer->name) }}">

        <label for="average_rating">Rating:</label>
        <input type="number" id="average_rating" name="average_rating" min="1" max="5" value="{{ old('rating', $beer->average_rating) }}">

        <label for="alc_percent">Alcohol percentage:</label>
        <input type="number" id="alc_percent" name="alc_percent" step="0.1" value="{{ old('alc_percent', $beer->alc_percent) }}">

        <label for="country">Country:</label>
        <input type="text" id="country" name="country" value="{{ old('country', $beer->country) }}">

        <label for="type">Beer type:</label>
        <input type="text" id="type" name="type" value="{{ old('type', $beer->type) }}">

        <label for="pitching">Pitching type:</label>
        <input type="text" id="pitching_type" name="pitching_type" value="{{ old('pitching_type', $beer->pitching_type) }}">

        <button type="submit">Save changes</button>
    </form>

    <div id="beerId" data-beer-id="{{ $beerId }}"></div>

</x-Layout>
