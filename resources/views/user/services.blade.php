@extends('user.master')
@section('content')

<!-- Hero Section -->
<section class="py-5 text-white" style="background: var(--main-gradient);">
    <div class="container text-center">
        <h1 class="display-4 mb-3 slider-h1">One Platform for All Pet Needs</h1>
        <p class="lead mb-4">Adopt, book vet services, or support shelters — all in one trusted marketplace</p>
    </div>
</section>

<!-- Pet Marketplace Section -->
<section class="ftco-section d-flex justify-content-center">
  <div class="roles-container">

    <!-- Pet Owner -->
    <div class="role-card" onclick="location.href='/petowner'">
      <h3 class="role-title">Pet Owners</h3>
      <p class="role-description">
        Browse adorable pets for adoption, purchase supplies, or book an appointment with a veterinarian for your furry friend.
      </p>
      <a href="/shop" class="btn-role" tabindex="0">Explore Pets</a>
    </div>

    <!-- Veterinarian -->
    <div class="role-card" onclick="location.href='/veterinarian'">
      <h3 class="role-title">Veterinarians</h3>
      <p class="role-description">
        Offer your professional services, consultations, and treatments directly to pet owners through our marketplace.
      </p>
      <a href="/vet" class="btn-role" tabindex="0">Visit Veterinarians</a>
    </div>

    
    <!-- Pet Shop -->
    <div class="role-card" onclick="location.href='/petshop'">
      <h3 class="role-title">Pet Shops</h3>
      <p class="role-description">
        Showcase pets, food, and accessories for sale, and reach more pet lovers through our trusted online platform.
      </p>
      <a href="/shop" class="btn-role" tabindex="0">Shop Now</a>
    </div>

  </div>
</section>

@endsection
