@include('layouts.header')

<div class="container py-4">
    <h1 class="text-center mb-4">Adoption Applications</h1>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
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
                                <form class="d-inline"
                                    action="{{ route('Applications_Page.update', [$application->getKey(), $status]) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm {{ $status === 'Approved' ? 'btn-success' : 'btn-danger' }}">{{ $label }}</button>
                                </form>
                            @endforeach
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No applications yet.</td>
                </tr>
            @endforelse
        </table>
    </div>
</div>