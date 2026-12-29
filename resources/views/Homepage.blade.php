@include('layouts.header')

<div class="container text-center py-4">
    <h1 class="mb-5">Pretty Paws Adoption Center</h1>
    <div class="row g-5 justify-content-center">
        @foreach ($pets->take(3) as $pet)
            <div class="col-md-4">
                <img src="{{ $pet->Image }}" alt="{{ $pet->Name }}" class="w-100 rounded-5 border object-fit-cover" height="350">
                <p class="mt-2">{{ $pet->Name }}</p>
            </div>
        @endforeach
    </div>
    <p class="lead mt-5">We help cats and dogs find loving homes. Meet our pets and apply to adopt.</p>
</div>