@include('layouts.header')

<h2>Adoption Applications</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Pet</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    @forelse ($applications as $application)
        <tr>
            <td>{{ $application->pet->Name }}</td>
            <td>{{ $application->adopter->Name }}</td>
            <td>{{ $application->adopter->Email }}</td>
            <td>{{ $application->adopter->Phone }}</td>
            <td>{{ $application->Reason }}</td>
            <td>{{ $application->Status }}</td>
            <td>
                @if ($application->Status === 'Pending')
                    @foreach (['Approved' => 'Approve', 'Rejected' => 'Reject'] as $status => $label)
                        <form action="{{ route('Applications_Page.update', [$application->getKey(), $status]) }}" method="POST">
                            @csrf
                            <button type="submit">{{ $label }}</button>
                        </form>
                    @endforeach
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td>No applications yet.</td>
        </tr>
    @endforelse
</table>