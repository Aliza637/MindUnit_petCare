@extends('user.master')
@section('content')
@php
use App\Models\add_pets;
$pets=add_pets::all();

@endphp
<!-- Hero Section -->
<section class="py-5 text-white " style="background: var(--main-gradient);">
    <div class="container text-center ">
        <h1 class="display-4 mb-3 slider-h1">Shop & Adopt Pets</h1>
        <p class="lead mb-4">
  Discover a variety of loving pets waiting for a forever home . Browse, choose, and adopt the companion that best matches your heart and lifestyle.
</p>
    
    </div>
</section>

<!-- Pet Food Section -->
<section class="ftco-section bg-light">
@if(session()->has('success'))
<p class="alert alert-success text-center">{{session()->get('success')}}</p>
@endif
@if(session()->has('danger'))
<p class="alert alert-danger text-center">{{session()->get('danger')}}</p>
@endif
  <div class="container">
        <h2 class="text-center mb-4 text-brown">Meet Our Lovely Pets</h2>
        <p class="text-center mb-5">    From playful puppies to gentle kittens, discover adorable companions waiting to bring joy into your home.
        </p>

    <div class="row">


      @if($pets)
    @foreach($pets as $pet)
      <div class="col-md-3 ftco-animate mb-4">
        <div class="block-7 border rounded shadow-sm">
          <div class="img" style="background-image: url('{{asset('images/petImages/' . $pet->pet_image )  }}'); height: 250px; background-size: cover; background-position: center;"></div>
          <div class="text-center p-4">
            <span class="excerpt d-block font-weight-bold ">{{$pet->pet_name}}</span>

            <ul class="mt-3 mb-3 list-unstyled">
              <li><b>Age:  </b>{{$pet->pet_age}}</li>
              <li><b>Breed:  </b>{{$pet->pet_breed}}</li>
              <li><b>Health Care status: </b>{{$pet->pet_health_status}}</li>
              <li><b>Other Details: </b>{{$pet->pet_other_details}}</li>
                  </ul>
            <form action="adoption_request/{{$pet->id}}" method="POST">
              @csrf
              @csrf
           <div class="button d-flex justify-content-center align-items-center ">
           <button type="submit" class="btn btn-warning py-2">Request Adoption</button>
           </div>
            </form>
          </div>
        </div>
      </div>
      @endforeach

      @endif
    </div>
  </div>
</section>

@endsection