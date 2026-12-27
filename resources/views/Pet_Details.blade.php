@include('layouts.header')

<table>
    <thead>
        <tr>
            <th colspan="2"><h2>{{ $pet->Name }}</h2></th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td colspan="2"><img src="{{ $pet->Image }}" alt="{{ $pet->Name }}" width="300"></td>
        </tr>
        <tr>
            <th>Species</th>
            <td>{{ $pet->Species }}</td>
        </tr>
        <tr>
            <th>Breed</th>
            <td>{{ $pet->Breed }}</td>
        </tr>
        <tr>
            <th>Age</th>
            <td>{{ $pet->Age }}</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td>{{ $pet->Gender }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $pet->Description }}</td>
        </tr>
        <tr>
            <th>Adoption Status</th>
            <td>{{ $pet->Adoption_Status }}</td>
        </tr>
        <tr>
            <th>Adopted By</th>
            <td>{{ $pet->Adopted_By ?? 'Nobody yet' }}</td>
        </tr>
        <tr>
            <th>Arrival Date</th>
            <td>{{ $pet->Arrived_Here }}</td>
        </tr>
    </tbody>
</table>