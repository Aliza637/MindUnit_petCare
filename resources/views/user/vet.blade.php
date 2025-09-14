@extends('user.master')
@section('content')

<!-- Doctors Section -->
 <!-- Hero Section -->
<section class="py-5 text-white" style="background: var(--main-gradient);">
    <div class="container text-center">
        <h1 class="display-4 mb-3 slider-h1">Your Trusted Veterinary Care Platform</h1>
        <p class="lead mb-4">Book appointments, consult expert vets, and manage your pet’s health — all in one place</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4 text-brown">Meet Our Veterinary Doctors</h2>
        <p class="text-center mb-5">Experienced and caring professionals who love pets as much as you do.</p>

        <div class="row justify-content-center">
            @foreach($doctors as $doctor)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4 d-flex align-items-stretch">
                <div class="card border-0 shadow w-100" style="border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;">
                    
                    <!-- Image -->
                    <div class="d-flex justify-content-center mt-3">
                        <img src="{{ asset('storage/'.$doctor->img) }}" 
                             alt="{{ $doctor->name }}" 
                             style="width:150px; height:150px; object-fit: cover; border-radius:50%; border: 3px solid #D4AF37;">
                    </div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column text-center flex-grow-1">
                        <h5 class="card-title text-dark">{{ $doctor->name }}</h5>
                        <p class="text-gold mb-3">{{ $doctor->role }}</p>
                        <!-- Button always at bottom -->
                        <a href="#appointment" 
                           class="btn btn-warning mt-auto book-doctor-btn"
                           data-doctor-id="{{ $doctor->id }}"
                           data-doctor-name="{{ $doctor->name }}">
                           Book Appointment
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Appointment Form Section -->
<section id="appointment" class="py-5 bg-light">
    <div class="container d-flex justify-content-center">
        <!-- Wider form: col-lg-10 means 10/12 width on large screens -->
        <div class="col-12 col-md-11 col-lg-10">
            <form action="{{ route('appointments.store') }}" method="POST" 
                  class="bg-white p-4 rounded shadow w-100">
                @csrf
                <input type="hidden" name="doctor_id" id="doctor_id">

                <div class="mb-3">
                    <input type="text" id="doctor_name" class="form-control text-dark" 
                           placeholder="Doctor Name" readonly>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="owner_name" class="form-control text-dark" placeholder="Owner Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="email" name="owner_email" class="form-control text-dark" placeholder="Owner Email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" name="owner_phone" class="form-control text-dark" placeholder="Phone Number" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="text" name="pet_name" class="form-control text-dark" placeholder="Pet Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <select name="pet_type" class="form-control text-dark" required>
                            <option value="">Select Pet Type</option>
                            <option value="Dog">Dog</option>
                            <option value="Cat">Cat</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="number" name="pet_age" class="form-control text-dark" placeholder="Pet Age (Years)" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <textarea name="message" class="form-control text-dark" rows="4" placeholder="Additional Details / Symptoms"></textarea>
                    </div>
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-gold px-4 py-2">Submit Appointment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.book-doctor-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const doctorId = this.dataset.doctorId;
            const doctorName = this.dataset.doctorName;
    document.getElementById('doctor_id').value = doctorId;
            document.getElementById('doctor_name').value = doctorName;
        });
    });
});
</script>

