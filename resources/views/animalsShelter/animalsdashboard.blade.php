@extends('animalsShelter.master')
@section('content')
@php

use App\Models\animals_shelter_profile_data;
$shelterData=animals_shelter_profile_data::where('shelter_admin_id',session()->get('user_id'))->first();

@endphp
<!-- Content -->
<div class="content-wrapper">
  <!-- Top Navbar -->
  <nav class="navbar navbar-dark mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
          <i data-feather="menu"></i>
        </button>
        <span class="navbar-brand mb-0 h1">Animal Shelter Dashboard</span>
      </div>
      <div class="d-flex align-items-center">
        <span class="text-white me-2 fw-semibold">{{$shelterData->shelter_name}}</span>
        @if(isset($shelterData->shelter_img))
      <img     src="{{ asset('images/shelterImages/' . $shelterData->shelter_img) }}" 

   
      alt="Admin"
           class="rounded-circle"
           style="width:40px; height:40px; object-fit:cover;"
           onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff';">
  
           @else
           <img     src="{{ asset('images/ownerImages/default.jpg') }}" 

   
alt="Admin"
     class="rounded-circle"
     style="width:40px; height:40px; object-fit:cover;"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff';">

@endif        </div>
    </div>
  </nav>
 <!-- Content Wrapper -->
<div class="div-wrapper p-4">

  <!-- Dashboard Stats -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary shadow-sm">
        <div class="card-body">
          <h5>Total Pets</h5>
          <h3>120</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success shadow-sm">
        <div class="card-body">
          <h5>Adopted</h5>
          <h3>85</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning shadow-sm">
        <div class="card-body">
          <h5>Pending Requests</h5>
          <h3>15</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger shadow-sm">
        <div class="card-body">
          <h5>Donations</h5>
          <h3>$2500</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Adoptions Table -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-light fw-bold">
      Recent Adoption Requests
    </div>
    <div class="card-body">
      <table class="table table-hover">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Pet Name</th>
            <th>Type</th>
            <th>Adopter</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Bella</td>
            <td>Dog</td>
            <td>Ali Khan</td>
            <td><span class="badge bg-success">Approved</span></td>
          </tr>
          <tr>
            <td>2</td>
            <td>Luna</td>
            <td>Cat</td>
            <td>Sara Ahmed</td>
            <td><span class="badge bg-warning">Pending</span></td>
          </tr>
          <tr>
            <td>3</td>
            <td>Max</td>
            <td>Dog</td>
            <td>John Doe</td>
            <td><span class="badge bg-danger">Rejected</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Announcements -->
  <div class="card shadow-sm">
    <div class="card-header bg-light fw-bold">
      Announcements
    </div>
    <div class="card-body">
      <ul>
        <li>📢 Free vaccination drive this weekend.</li>
        <li>🐾 Adoption fair scheduled on 25th September.</li>
        <li>💰 Donations drive successfully reached $5000 goal.</li>
      </ul>
    </div>
  </div>

</div>

</div>
@endsection