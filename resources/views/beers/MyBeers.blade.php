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
        </tr>
        </thead>

        <tbody>
            @foreach($beers as $beer)
                <tr>
                    <td>{{ $beer->name }}</td>
                    <td>{{ $beer->average_rating }}</td>
                    <td>{{ $beer->alc_percent }}</td>
                    <td>{{ $beer->country }}</td>
                    <td>{{ $beer->type }}</td>
                    <td>{{ $beer->pitching_type }}</td>
                    <td>
                        <a href="{{ route('beer.edit', $beer->id) }}">
                            <button type="button">Edit</button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-Layout>
