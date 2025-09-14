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
        <span class="navbar-brand mb-0 h1"> List Adoptable Pets</span>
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
  <div class="contain">
    <h2 class="h2">List Adoptable Pets</h2>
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
    <form id="petForm" class="form" onsubmit="return validatePetForm()" action="add_pets" method="post" enctype="multipart/form-data">
      @csrf 
    <div class="form-group">
            <label class="label" for="pet_name">Pet Name:</label>
            <input class="input" type="text" id="pet_name" name="pet_name" >
        </div>

        <div class="form-group">
            <label class="label" for="age">Age:</label>
            <input class="input" type="number" id="age" name="pet_age" >
        </div>

        <div class="form-group">
            <label class="label" for="breed">Breed:</label>
            <input class="input"type="text" id="breed" name="pet_breed" >
        </div>

        <div class="form-group">
            <label class="label" for="health_status">Health Status:</label>
            <input class="input"type="text" id="health_status" name="pet_health_status" >
        </div>

        <div class="form-group">
            <label class="label" for="pet_image">Upload Pet Image:</label>
            <input class="input"type="file" id="pet_image" name="pet_image" accept="image/*" >
        </div>

        <div class="form-group">
            <label class="label" for="other_details">Other Details:</label>
            <textarea class="textarea" id="other_details" name="pet_other_details" rows="4"></textarea>
        </div>

        <button type="submit" class="sub-btn">Add Pet</button>
    </form>

    <p id="error-message" class="error-message"></p>
</div>
</div>











@endsection