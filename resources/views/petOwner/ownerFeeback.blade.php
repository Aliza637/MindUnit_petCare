@extends('petOwner.master')

@section('content')
@php
use App\Models\petOwnerProfileData;
$ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();
use App\Models\feedback_about_doctor;
$feedbacks=feedback_about_doctor::where('owner_id',session()->get('user_id'))->get();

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
        <div class="d-flex align-items-center">
            <span class="text-white me-2 fw-semibold">Demo User</span>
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

@endif        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="content">
    <div class="row">
        <!-- Feedback Form -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm p-4 h-100">
                <h4 class="mb-4">Leave Feedback for a Doctor</h4>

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
                <form action="add_feedback" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input  name="owner_name" type="text" class="form-control" id="name" placeholder="Enter your name" value="{{$ownerData->owner_name}}" >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Your Email</label>
                        <input name="owner_email" readonly type="email" class="form-control" id="email"  readonly value="{{$ownerData->email}}">
                    </div>

                    <div class="mb-3">
                        <label for="doctorName" class="form-label">Doctor's Name</label>
                        <input type="text" name="doctor_name" class="form-control" id="doctorName" placeholder="Enter doctor's name" >
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select class="form-select" id="rating" name="rating">
                            <option selected disabled value="">Select rating</option>
                            <option value="5">Excellent (5)</option>
                            <option value="4">Very Good (4)</option>
                            <option value="3">Good (3)</option>
                            <option value="2">Fair (2)</option>
                            <option value="1">Poor (1)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Your Feedback</label>
                        <textarea class="form-control" name="feedback" id="message" rows="4" placeholder="Write your feedback..." ></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning text-white w-100">Submit Feedback</button>
                </form>
            </div>
        </div>

        <!-- Previous Reviews Table -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm p-4 h-100">
                <h4 class="mb-4">Your Previous Reviews</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th style="width: 5%;">#</th>
                                <th style="width: 25%;">Doctor</th>
                                <th style="width: 10%;">Rating</th>
                                <th style="width: 40%;">Feedback</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @if($feedbacks)
                           @foreach($feedbacks as $feedback)
                           <tr>
                                <td class="text-center">1</td>
                                <td>Dr. {{$feedback->doctor_name}}</td>
                                <td class="text-center"><span class="badge bg-success">{{$feedback->rating}}</span></td>
                                <td>{{$feedback->feedback}}</td>
                         
                            </tr>
                           @endforeach
                          @endif
                                
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
