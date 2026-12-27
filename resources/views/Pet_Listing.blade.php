@include('layouts.header')

<table border="2">
    <thead>
        <tr>
            <th>Name</th>
            <th>Species</th>
            <th>Image</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pets as $pet)
            <tr>
                <td>{{ $pet->Name }}</td>
                <td>{{ $pet->Species }}</td>
                <td><img src="{{ $pet->Image }}" width="100px" height="200px"/></td>
            </tr>
        @endforeach
    </tbody>
</table>