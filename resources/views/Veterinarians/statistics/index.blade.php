@extends('Veterinarians.master')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-brown">
            <i class="bi bi-bar-chart-line-fill me-2"></i> Animal Shelter Statistics
        </h2>
        <p class="text-white z-1">A quick overview of animal shelter activities and records</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4">
        <!-- Total Animals -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 stat-card">
                <div class="card-body text-center p-4" style="background: var(--main-gradient); border-radius: 15px;">
                    <div class="mb-3">
                        <i class="bi bi-paw fs-1 text-brown"></i>
                    </div>
                    <h5 class="fw-bold text-white">Total Animals</h5>
                    <p class="fs-4 fw-bold text-white mb-0">120</p>
                </div>
            </div>
        </div>

        <!-- Adoptions Completed -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 stat-card">
                <div class="card-body text-center p-4" style="background: linear-gradient(45deg, var(--main-gold), var(--main-brown)); border-radius: 15px;">
                    <div class="mb-3">
                        <i class="bi bi-heart-fill fs-1 text-gold"></i>
                    </div>
                    <h5 class="fw-bold text-white">Adoptions Completed</h5>
                    <p class="fs-4 fw-bold text-white mb-0">85</p>
                </div>
            </div>
        </div>

        <!-- Vaccinations -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 stat-card">
                <div class="card-body text-center p-4" style="background: linear-gradient(45deg, var(--main-orange), var(--main-brown)); border-radius: 15px;">
                    <div class="mb-3">
                        <i class="bi bi-syringe fs-1 text-orange"></i>
                    </div>
                    <h5 class="fw-bold text-white">Vaccinations</h5>
                    <p class="fs-4 fw-bold text-white mb-0">310</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Note -->
    <div class="text-center mt-5">
        <small class="text-white">Data updates every 24 hours</small>
    </div>
</div>

<!-- Extra Hover Effect -->
<style>
    .stat-card:hover {
        transform: translateY(-5px);
        transition: 0.3s ease-in-out;
    }

    .text-gold { color: var(--main-gold); }
    .text-brown { color: var(--main-brown); }
    .text-orange { color: var(--main-orange); }
</style>
@endsection
