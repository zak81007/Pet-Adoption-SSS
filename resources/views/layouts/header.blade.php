<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pretty Paws Adoption Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body>
    <header>
        <nav class="nav justify-content-center border-bottom py-2">
            <a class="nav-link" href="{{ url('/') }}">Home</a>
            <a class="nav-link" href="{{ url('Pet_Listing') }}">See Pets</a>
            <a class="nav-link" href="{{ url('/Add_Pet') }}">Add a new Pet</a>
            <a class="nav-link" href="{{ url('/Applications_Page') }}">Check Applications</a>
        </nav>
    </header>
</body>