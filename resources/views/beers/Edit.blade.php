<x-Layout title="Edit Beer">

    <h2>Edit beer</h2>
    <form>
        <label for="name">Beer name:</label>
        <input type="text" id="name" name="name" value="Grøn Tuborg">

        <label for="rating">Rating:</label>
        <input type="number" id="rating" name="rating" min="1" max="5" value="5">

        <label for="alcohol">Alcohol percentage:</label>
        <input type="number" id="alcohol" name="alcohol" step="0.1" value="4.6">

        <label for="country">Country:</label>
        <input type="text" id="country" name="country" value="Denmark">

        <label for="type">Beer type:</label>
        <select name="type" id="type">
            <option value="pilsner" selected>Pilsner</option>
            <option value="lager">Lager</option>
            <option value="ipa">IPA</option>
            <option value="stout">Stout</option>
            <option value="ale">Ale</option>
            <option value="other">Other</option>
        </select>

        <label for="pitching">Pitching type:</label>
        <select name="pitching" id="pitching">
            <option value="bottomfermented" selected>Bottom-fermented</option>
            <option value="topfermented">Top-fermented</option>
            <option value="spontaneouslyfermented">Spontaneously-fermented</option>
        </select>
        <button type="submit">Save changes</button>
    </form>
</x-Layout>
