@include('layouts.header')

<div>
    <h2>Pretty Paws Adoption Center</h2>
    <table>
        <tr>
            @foreach ($pets as $pet)
                <td>
                    <img src="{{ $pet->Image }}" width="100px" height="200px"/>
                    <p>{{ $pet->Name }}</p>
                </td>
            @endforeach
        </tr>
    </table>
</div>
