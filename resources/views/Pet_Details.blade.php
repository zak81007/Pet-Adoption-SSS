@include('layouts.header')

<table>
    <thead>
        <tr>
            <th colspan="2"><h2>{{ $pet->Name }}</h2></th>
        </tr>
    </thead>

    @if ($pet->Species === 'Cat' && $pet->cat)
        <tr>
            <th>Indoor Only</th>
            <td>{{ $pet->cat->Indoor_Only ? 'Yes' : 'No' }}</td>
        </tr>
        <tr>
            <th>Litter Trained</th>
            <td>{{ $pet->cat->Litter_Trained ? 'Yes' : 'No' }}</td>
        </tr>
        <tr>
            <th>Temperament</th>
            <td>{{ $pet->cat->Temperament }}</td>
        </tr>
    @elseif ($pet->Species === 'Dog' && $pet->dog)
        <tr>
            <th>Training Level</th>
            <td>{{ $pet->dog->Training_Level }}</td>
        </tr>
        <tr>
            <th>Exercise Needs</th>
            <td>{{ $pet->dog->Excercise_Needs }}</td>
        </tr>
        <tr>
            <th>Good With Children</th>
            <td>{{ $pet->dog->Good_With_Children ? 'Yes' : 'No' }}</td>
        </tr>
    @endif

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