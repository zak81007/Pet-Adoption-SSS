@include('layouts.header')
<br><br>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<form action="{{ url('/Add_Pet') }}" method="POST">
    @csrf

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <label for="name">Name:</label>
    <input type="text" name="Name" id="name" value="{{ old('Name') }}" required>
    <br><br>

    <label for="species">Species:</label>
    <select name="Species" id="species" required>
        <option value="">Select Species</option>
        @foreach (['Dog', 'Cat'] as $option)
            <option value="{{ $option }}" @selected(old('Species') == $option)>{{ $option }}</option>
        @endforeach
    </select>
    <br><br>

    <label for="breed">Breed:</label>
    <input type="text" name="Breed" id="breed" value="{{ old('Breed') }}" required>
    <br><br>

    <label for="age">Age:</label>
    <input type="number" name="Age" id="age" min="0" value="{{ old('Age') }}" required>
    <br><br>

    <label for="gender">Gender:</label>
    <select name="Gender" id="gender" required>
        <option value="">Select Gender</option>
        @foreach (['Male', 'Female'] as $option)
            <option value="{{ $option }}" @selected(old('Gender') == $option)>{{ $option }}</option>
        @endforeach
    </select>
    <br><br>

    <label for="description">Description:</label>
    <textarea name="Description" id="description" required>{{ old('Description') }}</textarea>
    <br><br>

    <label for="image">Image URL:</label>
    <input type="url" name="Image" id="image" value="{{ old('Image') }}" required>
    <br><br>

    <label for="adoption_status">Adoption Status:</label>
    <select name="Adoption_Status" id="adoption_status" required>
        @foreach (['Available', 'Pending', 'Adopted'] as $option)
            <option value="{{ $option }}" @selected(old('Adoption_Status') == $option)>{{ $option }}</option>
        @endforeach
    </select>
    <br><br>

    <label for="adopted_by">Adopted By:</label>
    <input type="text" name="Adopted_By" id="adopted_by" value="{{ old('Adopted_By') }}">
    <br><br>

    <label for="arrived_here">Arrival Date:</label>
    <input type="date" name="Arrived_Here" id="arrived_here" value="{{ old('Arrived_Here') }}" required>
    <br><br>

    <h3>Cats only</h3>
    @foreach (['Indoor_Only' => 'Indoor Only', 'Litter_Trained' => 'Litter Trained'] as $field => $label)
        <label for="{{ $field }}">{{ $label }}:</label>
        <select name="{{ $field }}" id="{{ $field }}">
            <option value="">Select</option>
            <option value="1" @selected(old($field) === '1')>Yes</option>
            <option value="0" @selected(old($field) === '0')>No</option>
        </select>
        <br><br>
    @endforeach

    <label for="temperament">Temperament:</label>
    <input type="text" name="Temperament" id="temperament" value="{{ old('Temperament') }}">
    <br><br>

    <h3>Dogs only</h3>
    <label for="training">Training Level:</label>
    <input type="text" name="Training_Level" id="training" value="{{ old('Training_Level') }}">
    <br><br>

    <label for="exercise">Exercise Needs:</label>
    <input type="text" name="Excercise_Needs" id="exercise" value="{{ old('Excercise_Needs') }}">
    <br><br>

    <label for="children">Good With Children:</label>
    <select name="Good_With_Children" id="children">
        <option value="">Select</option>
        <option value="1" @selected(old('Good_With_Children') === '1')>Yes</option>
        <option value="0" @selected(old('Good_With_Children') === '0')>No</option>
    </select>
    <br><br>

    <button type="submit">Add Pet</button>
</form>