<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Pet Care </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  
    <link href="https://fonts.googleapis.com/css?family=Montserrat:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  </head>
  <body>
  @php

use App\Models\petOwnerProfileData;
use App\Models\web_users;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();
$user=web_users::find(session()->get('user_id'))
@endphp

    <div class="wrap">
      <div class="container">
        <div class="row">
          <div class="col-md-6 d-flex align-items-center">
            <p class="mb-0 phone pl-md-2">
              <a href="#" class="mr-2"><span class="fa fa-phone mr-1"></span> +00 1234 567</a> 
              <a href="#"><span class="fa fa-paper-plane mr-1"></span> youremail@email.com</a>
            </p>
          </div>
          <div class="col-md-6 d-flex justify-content-md-end">
            <div class="social-media">
              <p class="mb-0 d-flex">
                <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"></span></a>
                <a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-dribbble"></span></a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- 🔹 Navbar --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white">
  <div class="container">
    <a class="navbar-brand text-dark" href="{{ url('/') }}">
      <span class="flaticon-pawprint-1 mr-2 text-primary"></span>Pet Care
    </a>
    

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="fa fa-bars text-dark"></span>
    </button>


    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link text-dark">Home</a></li>
        <li class="nav-item"><a href="{{ url('/about') }}" class="nav-link text-dark">About</a></li>
        <li class="nav-item"><a href="{{ url('/veterinarians') }}" class="nav-link text-dark">Veterinarian</a></li>
        <li class="nav-item"><a href="{{ url('/services') }}" class="nav-link text-dark">Services</a></li>
        <li class="nav-item"><a href="{{ url('/gallery') }}" class="nav-link text-dark">Gallery</a></li>
        <li class="nav-item"><a href="{{ url('/shop') }}" class="nav-link text-dark">Pet Shop</a></li>
        <li class="nav-item"><a href="{{ url('/blogsstore') }}" class="nav-link text-dark">Blog</a></li>
        <li class="nav-item"><a href="{{ url('/contact') }}" class="nav-link text-dark">Contact</a></li>

      @if(session()->has('user_id'))
      <li class="nav-item dropdown d-flex align-items-center ml-3">
  <a href="#" class="nav-link dropdown-toggle p-0" id="navbarDropdown" role="button" data-toggle="dropdown">
    @if(isset($ownerData->owner_img))
    <img src="{{ asset('images/ownerImages/' . $ownerData->owner_img) }}"
         alt="User"
         class="user-profile-img"
         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode(session('user_name')) }}&background=random&color=fff';">

         @else
  <img src="{{ asset('images/ownerImages/default.jpg') }}"
         alt="User"
         class="user-profile-img"
         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode(session('user_name')) }}&background=random&color=fff';">


  @endif
  
        </a>
  <div class="dropdown-menu dropdown-menu-right">
    @if($user->role=='Pet Owner')
    <a class="dropdown-item" href="{{ url('/ownerDashboard') }}">My Profile</a>
    @elseif($user->role=='Animals Shelter')
    <a class="dropdown-item" href="{{ url('/animalsdashboard') }}">My Profile</a>
    @elseif($user->role=='veterinarian')
    <a class="dropdown-item" href="{{ url('/veterinariansview') }}">My Profile</a>

    @endif
    <a class="dropdown-item" href="{{ url('/logout') }}">Logout</a>
  </div>
</li>

   

@else
<li class="nav-item d-lg-none">
  <a href="{{ url('/login') }}" class="btn btn-warning w-100 my-2">Login</a>
</li>
<li class="nav-item d-lg-none">
  <a href="{{ url('/regis') }}" class="btn btn-warning w-100 mb-2">Register</a>
</li>
      @endif


 @if(session()->has('user_id'))

 @else
 <div class="d-none d-lg-flex align-items-center ml-lg-3">
  <a href="{{ url('/login') }}" class="btn btn-warning btn-sm mr-2">Login</a>
  <a href="{{ url('/regis') }}" class="btn btn-warning btn-sm">Register</a>
</div>
 @endif

    </div>
  </div>
</nav>


    <main>
      @yield('content')
    </main>
    <footer class="footer bg-white text-dark pt-5 pb-4 shadow-lg" style="border-top: 4px solid gold;">
  <div class="container">
    <div class="row">

      <!-- Brand / About -->
      <div class="col-md-6 col-lg-3 mb-4">
        <h2 class="footer-heading text-uppercase fw-bold text-warning mb-3">Petsitting</h2>
        <p class="small text-muted">Trusted pet sitting & care services. We treat your pets like family, providing love, comfort, and care.</p>
       <ul class="list-inline mt-3">
  <li class="list-inline-item">
    <a href="#"><i class="fa-brands fa-twitter fa-lg text-dark"></i></a>
  </li>
  <li class="list-inline-item">
    <a href="#"><i class="fa-brands fa-facebook fa-lg text-dark"></i></a>
  </li>
  <li class="list-inline-item">
    <a href="#"><i class="fa-brands fa-instagram fa-lg text-dark"></i></a>
  </li>
</ul>

      </div>
<!-- Latest News -->
<div class="col-md-6 col-lg-3 mb-4">
  <h2 class="footer-heading text-uppercase fw-bold text-warning mb-3">Latest News</h2>
  
  <!-- News Item 1 -->
  <div class="d-flex align-items-start mb-3">
    <img src="{{ asset('images/image_1.jpg') }}" 
         class="rounded shadow-sm mr-3" 
         style="width:70px; height:70px; object-fit:cover;">
    <div>
      <a href="#" class="text-dark font-weight-semibold small d-block">
        Even the all-powerful Pointing has no control...
      </a>
      <small class="text-muted">
        <i class="fa fa-calendar text-warning"></i> April 7, 2020
      </small>
    </div>
  </div>

  <!-- News Item 2 -->
  <div class="d-flex align-items-start">
    <img src="{{ asset('images/image_2.jpg') }}" 
         class="rounded shadow-sm mr-3" 
         style="width:70px; height:70px; object-fit:cover;">
    <div>
      <a href="#" class="text-dark font-weight-semibold small d-block">
        Even the all-powerful Pointing has no control...
      </a>
      <small class="text-muted">
        <i class="fa fa-calendar text-warning"></i> April 7, 2020
      </small>
    </div>
  </div>

</div>


      <!-- Quick Links -->
      <div class="col-md-6 col-lg-3 mb-4">
        <h2 class="footer-heading text-uppercase fw-bold text-warning mb-3">Quick Links</h2>
        <ul class="list-unstyled">
          <li><a href="{{ url('/') }}" class="text-dark d-block py-1">Home</a></li>
          <li><a href="{{ url('/about') }}" class="text-dark d-block py-1">About</a></li>
          <li><a href="{{ url('/services') }}" class="text-dark d-block py-1">Services</a></li>
          <li><a href="{{ url('/gallery') }}" class="text-dark d-block py-1">Gallery</a></li>
          <li><a href="{{ url('/blog') }}" class="text-dark d-block py-1">Blog</a></li>
          <li><a href="{{ url('/contact') }}" class="text-dark d-block py-1">Contact</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-md-6 col-lg-3 mb-4">
        <h2 class="footer-heading text-uppercase fw-bold text-warning mb-3">Have a Question?</h2>
        <ul class="list-unstyled small">
          <li class="mb-2"><i class="fa fa-map-marker text-warning me-2"></i> 203 Fake St. Mountain View, San Francisco, CA</li>
          <li class="mb-2"><i class="fa fa-phone text-warning me-2"></i> +2 392 3929 210</li>
          <li><i class="fa fa-envelope text-warning me-2"></i> info@yourdomain.com</li>
        </ul>
      </div>

    </div>

    <!-- Copyright -->
    <div class="row mt-4">
      <div class="col-md-12 text-center">
        <marquee behavior="scroll" direction="left" scrollamount="6">
          <p style="font-size:22px; color:gold; text-shadow: 2px 2px 6px rgba(0,0,0,0.4); font-weight:bold; margin:0;">
            © <script>document.write(new Date().getFullYear());</script> Petsitting. All rights reserved | Made with 
            <i class="fa fa-heart text-danger"></i> by 
            <a href="#" target="_blank" style="color:gold; text-decoration:none;">Mind Unit</a>
          </p>
        </marquee>
      </div>
    </div>
  </div>
</footer>



    {{-- 🔹 Scripts --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('js/jquery.timepicker.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/scrollax.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
  </body>
</html>
