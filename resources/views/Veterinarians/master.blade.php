<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pet Doctor Dashboard</title>

  <!-- Bootstrap -->
   <link rel="icon" href="{{ asset('images/beautiful-autumn-lifestyle.jpg') }}" type="image/x-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('Veterinariansdashboard/style.css') }}">

 
</head>
<body>
@php
use App\Models\web_users;



$ownerData = web_users::where('id', session()->get('user_id'))->first();
@endphp
<!-- Sidebar -->
<aside class="left-sidebar" id="sidebar">
  <h4 class="mb-4">🐾 Pet Doctor</h4>
  <nav class="sidebar-nav">
    <a href="{{url('/veterinariansview')}}"><i data-feather="home" class="me-2"></i> Dashboard</a>
        <a href="{{route('doctors.index')}}"><i data-feather="activity" class="me-2"></i> Doctor Records Add</a>
      <a href="{{ route('appointments.index') }}" class="me-2"><i data-feather="file-text" class="me-2"></i> Appointment Records</a>
      <a href="{{ route('blogs.index') }}" class="me-2"><i data-feather="file-text" class="me-2"></i> Blog Records  </a>

      <a href="{{ url('/static') }}"><i data-feather="activity" class="me-2"></i> Pet Health Records</a>
      <a href="{{ url('logout') }}"><i data-feather="arrow-left" class="me-2"></i>Logout</a>

      <a href="{{ url('/') }}"><i data-feather="arrow-left" class="me-2"></i> Back to Website</a>
  </nav>
</aside>

<!-- Content -->
<div class="content-wrapper">
  <!-- Top Navbar -->
  <nav class="navbar navbar-dark mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <button class="btn btn-outline-light d-lg-none me-3" id="sidebarToggle">
          <i data-feather="menu"></i>
        </button>
        <span class="navbar-brand mb-0 h1">Pet Doctor Dashboard</span>
      </div>

      <!-- Right Side (Admin Info) -->
      <div class="d-flex align-items-center">
        <span class="text-white me-2 fw-semibold">{{$ownerData->name}}</span>
        <img src="{{ asset('user/images/admin.jpg') }}"
             alt="Admin"
             class="rounded-circle"
             style="width:40px; height:40px; object-fit:cover;"
             onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff';">
      </div>
    </div>
  </nav>

  <!-- Page Content -->
  <div class="container-fluid">
    @yield('content')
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
</body>
</html>
