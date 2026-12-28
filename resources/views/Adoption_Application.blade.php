@include('layouts.header')

<h2>Apply to adopt {{ $pet->Name }}</h2>

<form action="{{ route('Adoption_Application.store', $pet->getKey()) }}" method="POST">
    @csrf

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @foreach (['Name' => 'text', 'Email' => 'email', 'Phone' => 'tel', 'Address' => 'text'] as $field => $type)
        <label for="{{ $field }}">{{ $field }}:</label>
        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" value="{{ old($field) }}" required>
        <br><br>
    @endforeach

    <label for="Reason">Why do you want to adopt?</label>
    <textarea name="Reason" id="Reason" required>{{ old('Reason') }}</textarea>
    <br><br>

    <button type="submit">Send Application</button>
</form>