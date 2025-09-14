@extends('animalsShelter.master')
@section('content')
@php

use App\Models\web_users;
use App\Models\animals_shelter_profile_data;
$shelterData=animals_shelter_profile_data::where('shelter_admin_id',session()->get('user_id'))->first();

$ownerData=web_users::where('id',session()->get('user_id'))->first();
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
        <span class="navbar-brand mb-0 h1">Profile Setting</span>
      </div>

      <!-- Right Side (Admin Info) -->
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
<!-- Content -->
<div class="content">
  <div class="card1" id="registerCard">
    <h2> Animal Shelter Admin Profile</h2>
    @if($errors->any())

@foreach($errors->all() as $error)
<p class="alert alert-danger">{{$error}}</p>
@endforeach


@endif
@if(session()->has('success'))
<p class="alert alert-success">{{session()->get('success')}}</p>
@endif
@if(session()->has('danger'))
<p class="alert alert-danger">{{session()->get('danger')}}</p>
@endif
    <form method="post" action="add_shelter_profile_data" enctype="multipart/form-data">
        @csrf
    <div class="form-grup">
        <label class="label1"for="ownerName">Upload Photo</label>
        <input class="input1" type="file" id="ownerName"   name="shelter_img" >
        @if($shelterData && isset($shelterData->shelter_img)) <img 
            src="{{ asset('images/shelterImages/' . $shelterData->shelter_img) }}" 
            alt="owner Image" 
    style="
      display: block; 
      margin: 10px auto;    /* centers horizontally */
      width: 80px;          /* small size */
      height: 80px;         /* make it square */
      border-radius: 50%;   /* circle */
      object-fit: cover;    /* cover so image fits circle nicely */
      border: 2px solid #ccc; /* optional: a light border */
    ">
    @endif
      </div>
      <div class="form-grup">
        <label class="label1"for="ownerName">Admin Name</label>
        <input class="input1"  name="shelter_name"  type="text" id="ownerName" placeholder="Enter full name" value="{{$ownerData->name}}" readonly>
      </div>
      <div class="form-group">
        <label  class="label1" for="contact">Contact Number</label>
        <input  class="input1"  name="shelter_number"  type="text" id="contact" placeholder="Enter contact number"  value="{{$shelterData->shelter_number}}">
      </div>
      <div class="form-group">
        <label  class="label1" for="email">Email ID</label>
        <input  class="input1"  name="shelter_email" type="email" id="email" placeholder="Enter email address"  value="{{$ownerData->email}}" readonly>
      </div>
      <div class="form-group">
        <label   class="label1" for="address">Address</label>
        <textarea  class="textarea1"  name="shelter_address"  id="address" rows="3" placeholder="Enter address" >{{$shelterData->shelter_address}}</textarea>
      </div>
    
      <button  class="button2" type="submit">Save Changes</button>
    </form>
    
  </div>

</div>
</div>
</div>


</div>
@endsection