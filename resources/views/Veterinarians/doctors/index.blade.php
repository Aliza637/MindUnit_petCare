@extends('Veterinarians.master')

@section('content')
<div class="container mt-5">
    <h2 class="text-center text-white mb-5">Doctors List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Add Doctor Button -->
    <div class="d-flex justify-content-center mb-4">
        <a href="{{ route('doctors.create') }}" class="btn btn-warning btn-lg" style="min-width: 200px;">
            Add Doctor
        </a>
    </div>

    <!-- Doctors Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-light text-center align-middle">
            <thead style="background: var(--main-brown); color: var(--main-gold);">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->role }}</td>
                    <td>
                        @if($doctor->img)
 <!-- Image Center -->
        <div class="d-flex justify-content-center mt-3">
            <img src="{{ asset('storage/'.$doctor->img) }}" 
                 alt="{{ $doctor->name }}" 
                 style="width:150px; height:150px; object-fit:cover; border-radius:50%;">
        </div>                        @else
                            N/A
                        @endif
                    </td>
                    <td class="d-flex justify-content-center gap-2">
                        <!-- Edit Button -->
                        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- Delete Button -->
                        <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this doctor?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@endsection
