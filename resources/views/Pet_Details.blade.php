@include('layouts.header')

<div class="container py-4">
    <h1 class="text-center mb-4">Pretty Paws Adoption Center</h1>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row g-4 align-items-center">
        <div class="col-md-8">
            <img src="{{ $pet->Image }}" alt="{{ $pet->Name }}" class="w-100 rounded-4 border object-fit-cover"
                height="350">
        </div>
        <div class="col-md-4 text-center">
            <h2>{{ $pet->Name }}</h2>
        </div>
    </div>
    <table class="table mt-4">
        <tbody>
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
        </tbody>
    </table>
</div>