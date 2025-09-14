@extends('Veterinarians.master')

@section('content')
<section id="add-doctor" class="py-5">
    <div class="container">
        <!-- Heading -->
        <h2 class="text-center mb-3 text-brown">Add New Doctor</h2>
        <p class="text-center mb-5 text-brown">Fill out the form below to add a new doctor to the system.</p>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Doctor Form Card -->
        <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-5 rounded shadow">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label for="name" class="form-label">Doctor Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter Doctor Name" required>
                </div>
                <div class="col-md-6">
                    <label for="role" class="form-label">Role / Specialty</label>
                    <input type="text" id="role" name="role" class="form-control" placeholder="Enter Role or Specialty" required>
                </div>
                <div class="col-md-12">
                    <label for="img" class="form-label">Doctor Image</label>
                    <input type="file" id="img" name="img" class="form-control" required>
                </div>
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-warning px-5 py-2 mt-3">Add Doctor</button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Styles -->

@endsection
