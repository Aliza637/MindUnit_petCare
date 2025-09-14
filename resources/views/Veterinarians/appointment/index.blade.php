@extends('Veterinarians.master')

@section('content')
<div class="container py-5">
    <!-- Centered Heading -->
    <h2 class="text-center mb-4 text-dark">Appointments List</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Owner Name</th>
                    <th>Email</th>
                    <th>Pet Name</th>
                    <th>Pet Type</th>
                    <th>Doctor</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->id }}</td>
                    <td>{{ $appointment->owner_name }}</td>
                    <td>{{ $appointment->owner_email }}</td>
                    <td>{{ $appointment->pet_name }}</td>
                    <td>{{ $appointment->pet_type }}</td>
                    <td>{{ $appointment->doctor ? $appointment->doctor->name : 'N/A' }}</td>
<td>
    @php
        // Set status or default
        $status = $appointment->status ?? 'Pending';
        // Determine button class based on status
        $btnClass = match($status) {
            'Pending'  => 'btn-warning',
            'Accepted' => 'btn-success',
            'Rejected' => 'btn-danger',
            default    => 'btn-secondary',
        };
    @endphp
    <button class="btn {{ $btnClass }} btn-sm" disabled>{{ $status }}</button>
</td>
                    <td class="d-flex justify-content-center gap-2">
                        <!-- Edit Button -->
                        <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- Delete Button -->
                        <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this appointment?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
