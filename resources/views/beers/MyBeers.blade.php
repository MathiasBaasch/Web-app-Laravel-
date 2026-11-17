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
        <tr>
            <td>Grøn Tuborg</td>
            <td>5</td>
            <td>4.6</td>
            <td>Denmark</td>
            <td>Pilsner</td>
            <td>Bottom-fermented</td>
            <td>
                <a href="Edit.Html">
                    <button>Edit</button>
                </a>

                <button>Delete</button>
            </td>
        </tr>

        <tr>
            <td>Guinness</td>
            <td>1</td>
            <td>4.2</td>
            <td>Ireland</td>
            <td>Stout</td>
            <td>Top-fermented</td>
            <Td>
                <button>Edit</button>
                <button>Delete</button>
            </Td>
        </tr>
        </tbody>
    </table>
</x-Layout>
