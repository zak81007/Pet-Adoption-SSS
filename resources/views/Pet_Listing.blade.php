@include('layouts.header')

<table border="2">
    <thead>
        <tr>
            <th>Name</th>
            <th>Species</th>
            <th>Image</th>
            <th>Adopted By</th>
            <th>Edit</th>
            <th>View</th>
            <th>Adopt</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pets as $pet)
            <tr>
                <td>{{ $pet->Name }}</td>
                <td>{{ $pet->Species }}</td>
                <td><img src="{{ $pet->Image }}" width="100px" height="200px" /></td>
                <td>{{ $pet->Adopted_By }}</td>
                <td>
                    <a href="{{ url('/Edit_Pet', $pet->getKey()) }}">
                        <button>Edit</button>
                    </a>
                </td>
                <td>
                    <a href="{{ route('Pet_Details', $pet->id) }}">
                        <button>View</button>
                    </a>
                </td>
                <td>
                    <a href="{{ route('Adoption_Application', $pet->id) }}">
                        <button>Adopt Now</button>
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>