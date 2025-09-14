@extends('petOwner.master')

@php
use App\Models\petOwnerProfileData;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();

  @endphp
@section('content')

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
 <!-- main content -->
 
 <div class="container">
         <h1>Appointment Details</h1>
         
         <table>
             <thead>
                 <tr>
                     <th>Appt Date</th>
                     <th>Booking Date</th>
                     <th>Amount</th>
                     <th>Status</th>
                 </tr>
             </thead>
             <tbody>
              <tr>
                <td>2025-09-20</td>
                <td>2025-09-10</td>
                <td>$150</td>
                <td class="cancelled">Cancelled</td>
            </tr>
                 <tr>
                     <td>2025-09-15</td>
                     <td>2025-09-10</td>
                     <td>$100</td>
                     <td class="pending">Pending</td>
                 </tr>
                 
                 <tr>
                  <td>2025-09-30</td>
                  <td>2025-09-15</td>
                  <td>$50</td>
                  <td class="confirm">Confirm</td>
              </tr>
              <tr>
                <td>2025-09-20</td>
                <td>2025-09-10</td>
                <td>$150</td>
                <td class="cancelled">Cancelled</td>
            </tr>
                 <tr>
                     <td>2025-09-25</td>
                     <td>2025-09-12</td>
                     <td>$200</td>
                     <td class="pending">Pending</td>
                 </tr>
                 
                 <tr>
                     <td>2025-09-30</td>
                     <td>2025-09-15</td>
                     <td>$50</td>
                     <td class="confirm">Confirm</td>
                 </tr>
             </tbody>
         </table>
     </div>












@endsection