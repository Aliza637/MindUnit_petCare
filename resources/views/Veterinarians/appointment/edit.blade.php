@extends('Veterinarians.master')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4 text-dark">Update Appointment Status</h2>

    <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="bg-white p-4 rounded shadow">
        @csrf
        @method('PUT')

        <!-- Show Appointment Info (Read-only) -->
        <div class="mb-3">
            <label>Owner Name</label>
            <input type="text" class="form-control" value="{{ old('owner_name', $appointment->owner_name) }}" readonly>
        </div>

        <div class="mb-3">
            <label>Pet Name</label>
            <input type="text" class="form-control" value="{{ old('pet_name', $appointment->pet_name) }}" readonly>
        </div>

        <div class="mb-3">
            <label>Doctor</label>
            <input type="text" class="form-control" value="{{ old('doctor_name', $appointment->doctor ? $appointment->doctor->name : 'N/A') }}" readonly>
        </div>

        <!-- Status Selection -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Accepted" {{ $appointment->status == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="Rejected" {{ $appointment->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success px-4">Update Status</button>
        </div>
    </form>
</div>
@endsection
