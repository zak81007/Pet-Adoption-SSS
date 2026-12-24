<style>
    table, th, td{
        border: black solid 1px;
    }
</style>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Species</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pets as $pet)
            <tr>
                <td>{{ $pet->Name }}</td>
                <td>{{ $pet->Species }}</td>
            </tr>
        @endforeach
    </tbody>
</table>