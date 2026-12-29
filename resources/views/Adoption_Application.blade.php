@include('layouts.header')

<div class="container py-4">
    <h1 class="text-center mb-5">Application for Adoption</h1>
    <div class="row g-5 justify-content-between">
        <form class="col-md-5" action="{{ route('Adoption_Application.store', $pet->getKey()) }}" method="POST">
            @csrf
            
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach
            
            @foreach (['Name' => 'text', 'Email' => 'email', 'Phone' => 'tel', 'Address' => 'text'] as $field => $type)
                <label class="form-label" for="{{ $field }}">{{ $field }}:</label>
                <input class="form-control mb-3" type="{{ $type }}" name="{{ $field }}" id="{{ $field }}"
                    value="{{ old($field) }}" required>
            @endforeach
            
            <label class="form-label" for="Reason">Why do you want to adopt?</label>
            <textarea class="form-control mb-3" name="Reason" id="Reason" required>{{ old('Reason') }}</textarea>
            
            <div class="text-center"><button type="submit" class="btn btn-primary">Adopt Now</button></div>
        </form>
        
        <div class="col-md-4 text-center">
            <img src="{{ $pet->Image }}" alt="{{ $pet->Name }}" class="w-100 rounded-5 border object-fit-cover"
                height="380">
            <h4 class="mt-3">{{ $pet->Name }}</h4>
            <p>{{ $pet->Breed }}, {{ $pet->Gender }}, age {{ $pet->Age }}</p>
        </div>
    </div>
</div>