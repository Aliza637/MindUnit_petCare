@extends('Veterinarians.master')

@section('content')
<div class="container mt-5">
    <h2 class="text-center text-white mb-5">Edit Doctor</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<!-- Edit Doctor Form -->
<div class="card p-5 mx-auto mb-5" style="max-width: 600px; background: var(--main-gradient); border-radius: 12px;">
    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Doctor Name -->
        <div class="mb-3">
            <label class="form-label text-white">Doctor Name</label>
            <input type="text" name="name" class="form-control" value="{{ $doctor->name }}" required>
        </div>

        <!-- Role / Specialty -->
        <div class="mb-3">
            <label class="form-label text-white">Role / Specialty</label>
            <input type="text" name="role" class="form-control" value="{{ $doctor->role }}" required>
        </div>

        <!-- Current Image -->
        <div class="mb-3">
            <label class="form-label text-white">Current Image</label><br>
            @if($doctor->img)
                <!-- Image Center -->
                <div class="d-flex justify-content-start mt-3">
                    <img src="{{ asset('storage/'.$doctor->img) }}" 
                         alt="{{ $doctor->name }}" 
                         style="width:100px; height:100px; object-fit:cover; border-radius:50%;">
                </div>
            @else
                <span class="text-white">No image uploaded</span>
            @endif
        </div>

        <!-- Upload New Image -->
        <div class="mb-3">
            <label class="form-label text-white">Upload New Image (optional)</label>
            <input type="file" name="img" class="form-control">
        </div>
<!-- Action Buttons -->
<div class="d-flex flex-column align-items-center gap-3 mt-4">
    <!-- Update Button -->
    <button type="submit" class="btn btn-warning btn-lg w-100" 
            style="max-width: 400px; height: 80px; font-size: 1.3rem;">
        Update Doctor
    </button>

    <!-- Delete Button -->
    <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" 
          onsubmit="return confirm('Are you sure to delete this doctor?');" 
          class="w-100" style="max-width: 400px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-lg w-100" style="height: 80px; font-size: 1.3rem;">
            Delete Doctor
        </button>
    </form>
</div>


    </form>
</div>


@endsection
