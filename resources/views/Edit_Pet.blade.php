@include('layouts.header')

<div class="container py-4" style="max-width: 700px;">
    <h1 class="text-center mb-4">Edit {{ $pet->Name }}</h1>
    <form action="{{ route('Edit_Pet.update', $pet->getKey()) }}" method="POST">
        @csrf
        
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endforeach
        
        <label class="form-label" for="name">Name:</label>
        <input class="form-control mb-3" type="text" name="Name" id="name" value="{{ old('Name', $pet->Name) }}" required>
        
        <label class="form-label" for="species">Species:</label>
        <select class="form-select mb-3" name="Species" id="species" required>
            <option value="">Select Species</option>
            @foreach (['Dog', 'Cat'] as $option)
                <option value="{{ $option }}" @selected(old('Species', $pet->Species) == $option)>{{ $option }}</option>
            @endforeach
        </select>
        
        <label class="form-label" for="breed">Breed:</label>
        <input class="form-control mb-3" type="text" name="Breed" id="breed" value="{{ old('Breed', $pet->Breed) }}" required>
        
        <label class="form-label" for="age">Age:</label>
        <input class="form-control mb-3" type="number" name="Age" id="age" value="{{ old('Age', $pet->Age) }}" min="0" required>
        
        <label class="form-label" for="gender">Gender:</label>
        <select class="form-select mb-3" name="Gender" id="gender" required>
            <option value="">Select Gender</option>
            @foreach (['Male', 'Female'] as $option)
                <option value="{{ $option }}" @selected(old('Gender', $pet->Gender) == $option)>{{ $option }}</option>
            @endforeach
        </select>
        
        <label class="form-label" for="description">Description:</label>
        <textarea class="form-control mb-3" name="Description" id="description" required>
            {{ old('Description', $pet->Description) }}
        </textarea>
        
        <label class="form-label" for="image">Image URL:</label>
        <input class="form-control mb-3" type="url" name="Image" id="image" value="{{ old('Image', $pet->Image) }}" required>
        
        <label class="form-label" for="adoption_status">Adoption Status:</label>
        <select class="form-select mb-3" name="Adoption_Status" id="adoption_status" required>
            @foreach (['Available', 'Pending', 'Adopted'] as $option)
                <option value="{{ $option }}" @selected(old('Adoption_Status', $pet->Adoption_Status) == $option)>{{ $option }}</option>
            @endforeach
        </select>
        
        <label class="form-label" for="adopted_by">Adopted By:</label>
        <input class="form-control mb-3" type="text" name="Adopted_By" id="adopted_by" value="{{ old('Adopted_By', $pet->Adopted_By) }}">
        
        <label class="form-label" for="arrived_here">Arrival Date:</label>
        <input class="form-control mb-3" type="date" name="Arrived_Here" id="arrived_here" value="{{ old('Arrived_Here', substr($pet->Arrived_Here ?? '', 0, 10)) }}" required>
        
        <h3>Cats only</h3>
        
        @foreach (['Indoor_Only' => 'Indoor Only', 'Litter_Trained' => 'Litter Trained'] as $field => $label)
            <label class="form-label" for="{{ $field }}">{{ $label }}:</label>
            <select class="form-select mb-3" name="{{ $field }}" id="{{ $field }}">
                <option value="">Select</option>
                <option value="1" @selected(old($field, $pet->cat->$field ?? '') == '1')>Yes</option>
                <option value="0" @selected(old($field, $pet->cat->$field ?? '') == '0')>No</option>
            </select>
        @endforeach
        
        <label class="form-label" for="temperament">Temperament:</label>
        <input class="form-control mb-3" type="text" name="Temperament" id="temperament" value="{{ old('Temperament', $pet->cat->Temperament ?? '') }}">
        
        <h3>Dogs only</h3>
        
        <label class="form-label" for="training">Training Level:</label>
        <input class="form-control mb-3" type="text" name="Training_Level" id="training" value="{{ old('Training_Level', $pet->dog->Training_Level ?? '') }}">
        
        <label class="form-label" for="exercise">Exercise Needs:</label>
        <input class="form-control mb-3" type="text" name="Excercise_Needs" id="exercise" value="{{ old('Excercise_Needs', $pet->dog->Excercise_Needs ?? '') }}">
        
        <label class="form-label" for="children">Good With Children:</label>
        <select class="form-select mb-3" name="Good_With_Children" id="children">
            <option value="">Select</option>
            <option value="1" @selected(old('Good_With_Children', $pet->dog->Good_With_Children ?? '') == '1')>Yes</option>
            <option value="0" @selected(old('Good_With_Children', $pet->dog->Good_With_Children ?? '') == '0')>No</option>
        </select>
        
        <div class="text-center"><button type="submit" class="btn btn-primary">Save Changes</button></div>
    </form>
</div>