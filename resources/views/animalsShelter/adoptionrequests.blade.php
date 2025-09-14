@extends('animalsShelter.master')

@section('content')
@php
use App\Models\adoptions;
use Carbon\Carbon;
$adoptions = adoptions::all();
@endphp

<div class="content-wrapper">
  <!-- Top Navbar -->
  <nav class="navbar navbar-dark mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
          <i data-feather="menu"></i>
        </button>
        <span class="navbar-brand mb-0 h1">Adoption Requests</span>
      </div>

      <div class="d-flex align-items-center">
        <span class="text-white me-2 fw-semibold">Shelter Name</span>
        <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" 
             alt="Admin"
             class="rounded-circle"
             style="width:40px; height:40px; object-fit:cover;">
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="card shadow-sm p-4">
      <h3 class="mb-4">Adoption Requests from Adopters</h3>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
        @if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
@endif
@if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
@endif
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Adopter Name</th>
              <th>Email</th>
              <th>Animal Interested</th>
              <th>Request Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @if($adoptions)
            @foreach($adoptions as $adoption)
            <tr>
              <td>{{ $adoption->id }}</td>
              <td>{{ $adoption->adopter_name }}</td>
              <td>{{ $adoption->adopter_email }}</td>
              <td>{{ $adoption->animal_name }}</td>
              @php
                $date = $adoption->created_at->format('d M Y');
              @endphp
              <td>{{ $date }}</td>
              <td>
                <!-- Instead of dropdown, use a select box directly -->
                <form action="{{ url('update_adoption_status', $adoption->id) }}" method="POST">
                  @csrf
                  <select name="status" class="form-select" aria-label="Status">
                    <option value="Pending" @if($adoption->status == 'Pending') selected @endif>Pending</option>
                    <option value="Approved" @if($adoption->status == 'Approved') selected @endif>Approved</option>
                    <option value="Rejected" @if($adoption->status == 'Rejected') selected @endif>Rejected</option>
                  </select>
             
              </td>
              <td>     <button type="submit" class="btn btn-sm btn-warning mt-2">Save Changes</button>
              </form></td>
            </tr>
            @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
