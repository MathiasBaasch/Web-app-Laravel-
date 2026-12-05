<x-Layout title="My Beers">
    <p>Beers you have reviewed</p>
    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Your rating</th>
            <th>Alc. percent</th>
            <th>Country</th>
            <th>Type</th>
            <th>Pitching type</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody>
            @foreach($reviews as $review)
                <tr>
                    <td>{{ $review->beer->name }}</td>
                    <td>{{ number_format($review->rating, 1) }}</td>
                    <td>{{ $review->beer->alc_percent }}</td>
                    <td>{{ $review->beer->country }}</td>
                    <td>{{ $review->beer->type }}</td>
                    <td>{{ $review->beer->pitching_type }}</td>
                    <td>
                        <a href="{{ route('beer.edit', $review->beer->id) }}">
                            <button type="button">Edit</button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-Layout>
