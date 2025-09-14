@extends('petOwner.master')



@section('content')
@php
use App\Models\pet_profile_data;
use App\Models\petOwnerProfileData;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();

$petData = pet_profile_data::where('owner_id', session()->get('user_id'))->first();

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
  <body>

    <div class="container">
        <h1>Pet Profile</h1>
        
      
        @if($errors->any())
  @foreach($errors->all() as $error)
    <p class="alert alert-danger">{{ $error }}</p>
  @endforeach
@endif

@if(session()->has('success'))
  <p class="alert alert-success">{{ session()->get('success') }}</p>
@endif

@if(session()->has('danger'))
  <p class="alert alert-danger">{{ session()->get('danger') }}</p>
@endif
        <!-- Pet profile form -->
        <form action="{{url('pet_profile_data')}}" method="post" class="profile-form" enctype="multipart/form-data">
          @csrf
            <!-- Upload photo button -->
        <div class="upload-section">
            <label for="pet-photo" class="upload-btn">Upload Pet Photo</label>
            <input type="file" name="pet_img" id="pet-photo" accept="image/*" class="upload-input" onchange="previewImage(event)">
            @if($petData && isset($petData->pet_img))
  <img 
    src="{{ asset('images/petImages/' . $petData->pet_img) }}" 
    alt="Pet Image" 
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

        <!-- Image Preview -->
        <div id="image-preview" class="image-preview">
            <img id="preview-img" src="" alt="Pet Image" />
        </div>
            <div class="form-group">
                <label for="pet-name">Pet Name</label>
                <input type="text" id="pet-name" name="pet_name" 
                value="@if($petData && isset($petData->pet_name)) {{$petData->pet_name}} @endif">
            </div>
            <div class="form-group">
                <label for="pet-age">Pet Age</label>
                <input type="text" id="pet-age" name="pet_age" 
                value="@if($petData && isset($petData->pet_age)) {{$petData->pet_age}} @endif">
            </div>
            <div class="form-group">
                <label for="pet-breed">Pet Breed</label>
                <input type="text" id="pet-breed" name="pet_breed" 
                value="@if($petData && isset($petData->pet_breed)) {{$petData->pet_breed}} @endif">
            </div>
            <div class="form-group">
                <label for="pet-color">Pet Color</label>
                <input type="text" id="pet-color" name="pet_color" 
                value="@if($petData && isset($petData->pet_color)) {{$petData->pet_color}} @endif">
            </div>
            <div class="form-group">
              <label for="pet-weight">Pet Weight</label>
              <input type="text" id="pet-weight" name="pet_weight" 
              value="@if($petData && isset($petData->pet_weight)) {{$petData->pet_weight}} @endif"> 
          </div>
          <div class="form-group">
            <label for="pet-medical">Pet Medical History</label>
            <input type="text" id="pet-medical" name="pet_medical_history" 
            value="@if($petData && isset($petData->pet_medical_history)) {{$petData->pet_medical_history}} @endif">
        </div>
            <!-- Save Changes Button -->
            <div class="save-btn-section">
                <button type="submit" class="save-btn">Save Changes</button>
            </div>
        </form>
    </div>

</div>
<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script>
  feather.replace();

  // Sidebar toggle
  document.getElementById("sidebarToggle").addEventListener("click", function() {
    document.getElementById("sidebar").classList.toggle("active");
  });
</script>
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