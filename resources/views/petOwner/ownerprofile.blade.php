@extends('petOwner.master')



@section('content')
@php
use App\Models\petOwnerProfileData;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();

@endphp

<!-- Top Navbar -->
<nav class="navbar navbar-dark mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
          <i data-feather="menu"></i>
        </button>
        <span class="navbar-brand mb-0 h1">Pet Owner Dashboard</span>
      </div>

      <!-- Right Side (Admin Info) -->
      <div class="d-flex align-items-center">
        <span class="text-white me-2 fw-semibold">{{session()->get('user_name')}}</span>
        @if(isset($ownerData->owner_img))
      <img     src="{{ asset('images/ownerImages/' . $ownerData->owner_img) }}" 

   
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

@endif      </div>
    </div>
  </nav>
 <!-- Content -->
    <div class="content">
      <div class="card" id="registerCard">
        <h2> Pet Owner Profile</h2>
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
        <form method="post" action="owner_profile_data" enctype="multipart/form-data">
          @csrf
           <!-- Upload photo button -->
        <div class="upload-section">
            <label for="pet-photo" class="upload-btn">Upload Pet Photo</label>
            <input type="file" name="owner_img" id="pet-photo" accept="image/*" class="upload-input" onchange="previewImage(event)">
            @if($ownerData && isset($ownerData->owner_img)) <img 
            src="{{ asset('images/ownerImages/' . $ownerData->owner_img) }}" 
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
          <div class="form-group">
            <label for="ownerName">Owner Name</label>
            <input type="text" id="ownerName" placeholder="Enter full name" 
            value="@if($ownerData && isset($ownerData->owner_name)){{$ownerData->owner_name}} @endif" name="owner_name">
            
          </div>
          <div class="form-group">
            <label for="contact">Contact Number</label>
            <input type="text" id="contact" placeholder="Enter contact number" 
            value="@if($ownerData && isset($ownerData->number)){{$ownerData->number}} @endif" name="number">
            
          </div>
          <div class="form-group">
            <label for="email">Email ID</label>
            <input type="email" id="email" placeholder="Enter email address"   
            value="@if($ownerData && isset($ownerData->email)){{$ownerData->email}} @endif" name="email" readonly>
          </div>
          <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" rows="3" placeholder="Enter address" name="address" >
            @if($ownerData && isset($ownerData->address)){{$ownerData->address}} @endif
          </textarea>
       
            
          </div>
          <div class="form-group">
            <label for="pets">Number of Pets</label>
            <select id="pets" name="number_of_pets">
            <option value="NULL" 
            >
             -</option>
              <option value="1" 
              @if($ownerData && $ownerData->number_of_pets==1)selected @endif>
              1</option>
              <option value="2"     @if($ownerData && $ownerData->number_of_pets==2)selected @endif>2</option>
              <option value="3+"     @if($ownerData && $ownerData->number_of_pets=='3+')selected @endif>3 or more</option>
            </select>
          </div>
          <button type="submit">Save Changes</button>
        </form>
        
      </div>

    </div>
    </div>
  </div>

</div>
<script>
   function previewImage(event) {
      var reader = new FileReader();
      reader.onload = function() {
          var output = document.getElementById('preview-img');
          output.src = reader.result;
          document.getElementById('image-preview').style.display = 'block';
      }
      reader.readAsDataURL(event.target.files[0]);
  }
</script>










@endsection