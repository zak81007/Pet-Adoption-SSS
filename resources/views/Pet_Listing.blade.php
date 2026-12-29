@include('layouts.header')

<div class="container-fluid text-center p-4">
    <h1 class="mb-4">Pretty Paws Adoption Center</h1>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
        
        @foreach($pets as $pet)
            <div class="col">
                <img src="{{ $pet->Image }}" alt="{{ $pet->Name }}" class="w-100 rounded-4 border object-fit-cover" height="220">
                <p class="my-2">{{ $pet->Name }} ({{ $pet->Species }})
                    @if ($pet->Adopted_By) <br>Adopted by {{ $pet->Adopted_By }} @endif
                </p>
        
                <div class="d-flex flex-wrap justify-content-center gap-1">
                    @if ($pet->Adoption_Status === 'Available')
                        <a href="{{ route('Adoption_Application', $pet->id) }}" class="btn btn-primary btn-sm">Adopt Now</a>
                    @endif
                
                    <a href="{{ route('Pet_Details', $pet->id) }}" class="btn btn-outline-primary btn-sm">View</a>
                    <a href="{{ url('/Edit_Pet', $pet->getKey()) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                    
                    <form action="{{ route('Delete_Pet', $pet->getKey()) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this pet?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>