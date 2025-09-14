<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pet Owner Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
<link rel="stylesheet" href="{{asset('css/petowner.css')}}">
</head>
<body>

<!-- Sidebar -->
<aside class="left-sidebar" id="sidebar">
  <h4 class="mb-4">🐾 Pet Owner</h4>
  <nav class="sidebar-nav">
    <a href="{{url('ownerDashboard')}}"><i data-feather="home" class="me-2"></i> Dashboard</a>
    <a href="{{url('ownerProfile')}}"><i data-feather="loader" class="me-2"></i> Pet Owner Profile</a>
    <a href="{{url('healthrecords')}}"><i data-feather="heart" class="me-2"></i> Health Record</a>
    <a href="{{url('manageDoc')}}"><i data-feather="bar-chart-2" class="me-2"></i> Manage Document</a>
    <a href="{{url('petProfile')}}"><i data-feather="activity" class="me-2"></i> Pet Profile</a>
    <a href="{{url('ownerFeeback')}}"><i data-feather="activity" class="me-2"></i>Feedback About Doctor</a>
    <a href="{{ url('logout') }}"><i data-feather="arrow-left" class="me-2"></i> Logout</a>

    <a href="{{ url('/') }}"><i data-feather="arrow-left" class="me-2"></i> Back to Website</a>
  </nav>
</aside>

<!-- Main content wrapper -->
<div class="content-wrapper">
  @yield('content') <!-- This is where your index page content will be injected -->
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
