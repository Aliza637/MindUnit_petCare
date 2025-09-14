<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{asset('animalsShelterAssets/style.css')}}">
  <title>🏠Animal Shelter  Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


  
  
</head>
<body>

<!-- Sidebar -->
<aside class="left-sidebar" id="sidebar">
  <h4 class="mb-4"> 🏠Animal Shelter</h4>
  <nav class="sidebar-nav">
    <a href="{{url('animalsdashboard')}}"><i data-feather="home" class="me-2"></i> Dashboard</a>
    <a href="{{url('shelterProfileSettings')}}"> <i data-feather="loader" class="me-2"></i>Profile Setting  </a>
   <a href="{{url('adoptablePetsList')}}"><i data-feather="heart" class="me-2"></i> List Adoptable Pets</a>
    <a href="{{url('adoptionrequests')}}"><i data-feather="activity" class="me-2"></i>Adoption Requests</a>
    <a href="{{ url('/logout') }}"><i data-feather="arrow-left" class="me-2"></i>Logout</a>
    <a href="{{ url('/') }}"><i data-feather="arrow-left" class="me-2"></i>Back to Website </a>
  </nav>
</aside>

@yield('content')


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script src="{{asset('animalsShelterAssets/script.js')}}">

</script>
</body>
</html>
