<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::prefix('/')->group(function () {




    Route::get('/', fn() => view('user.index'))->name('index');
    Route::get('/about', fn() => view('user.about'))->name('about');
    Route::get('/services', fn() => view('user.services'))->name('services');
    Route::get('/gallery', fn() => view('user.gallery'))->name('gallery');
    Route::get('/shop', fn() => view('user.shop'))->name('shop');
    Route::get('/blog', fn() => view('user.blog'))->name('blog');
    Route::get('/contact', fn() => view('user.contact'))->name('contact');
    Route::get('/adopt', fn() => view('user.adopt'))->name('adopt');
    Route::get('/veterinariansview', fn() => view('Veterinarians.doctors.dashboard'))->name('veterinarians.dashboard');


    //  Blogs ke liye CRUD routes
Route::resource('blogs', BlogController::class);
Route::get('/blogsstore', [BlogController::class, 'showpage'])->name('blogs.store');
//contact routes
Route::get('/contact', function () {
  return view('contact');  // Shows the contact form page
})->name('contact.form');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
   //authentication
    Route::get('/login', fn() => view('user.login'))->name('login');
    Route::get('/regis', fn() => view('user.registation'))->name('regis');
    Route::get('/role', fn() => view('user.role'))->name('role');
    Route::get('/forgotPassword', fn() => view('user.forgotPassword'))->name('forgotPassword');
    Route::get('/sendCodeEmail', fn() => view('user.sendCodeEmail'))->name('sendCodeEmail');
    Route::get('/verifyCode', fn() => view('user.verifyCode'))->name('verifyCode');
    Route::get('/resetPassword', fn() => view('user.resetPassword'))->name('resetPassword');

  //pet owner dashboard dynamic links
    Route::get('/ownerDashboard', fn() => view('petOwner.ownerDashboard'))->name('ownerDashboard');
    Route::get('/petProfile', fn() => view('petOwner.petProfile'))->name('petProfile');
    Route::get('/ownerProfile', fn() => view('petOwner.ownerprofile'))->name('ownerprofile');
    Route::get('/manageDoc', fn() => view('petOwner.manageDoc'))->name('manageDoc');
    Route::get('/healthrecords', fn() => view('petOwner.healthrecords'))->name('healthrecords');
    Route::get('/ownerFeeback', fn() => view('petOwner.ownerFeeback'))->name('ownerFeeback');

    Route::post('/owner_profile_data',[AuthController::class,'owner_profile_data']);
    Route::post('/add_pet_health_record',[AuthController::class,'add_pet_health_record']);
    Route::get('/delete_pet_health_record/{id}',[AuthController::class,'delete_pet_health_record']);
    Route::post('/update_pet_health_record/{id}',[AuthController::class,'update_pet_health_record']);

    Route::post('/add_pet_document',[AuthController::class,'add_pet_document']);
    Route::get('/delete_pet_document/{id}',[AuthController::class,'delete_pet_document']);
    Route::post('/update_pet_document/{id}',[AuthController::class,'update_pet_document']);
    Route::post('/pet_profile_data',[AuthController::class,'pet_profile_data']);
    Route::post('/add_feedback',[AuthController::class,'add_feedback']);



  //animals shelter dashboard dynamic links
  Route::get('/animalsdashboard', fn() => view('animalsShelter.animalsdashboard'))->name('animalsdashboard');
  Route::get('/shelterProfileSettings', fn() => view('animalsShelter.shelterProfileSettings'))->name('shelterProfileSettings');
  Route::get('/adoptablePetsList', fn() => view('animalsShelter.adoptablePetsList'))->name('adoptablePetsList');
  Route::get('/adoptionrequests', fn() => view('animalsShelter.adoptionrequests'))->name('adoptionrequests');
    
  Route::post('/add_shelter_profile_data',[AuthController::class,'add_shelter_profile_data']);
  Route::post('/add_pets',[AuthController::class,'add_pets']);
  Route::post('/adoption_request/{id}',[AuthController::class,'adoption_request']);
  Route::post('/update_adoption_status/{id}',[AuthController::class,'update_adoption_status']);







    Route::get('/veterinarians', fn() => view('Veterinarians.vaccine.dashboard'))
         ->name('veterinarians.dashboard');

         Route::post('/register',[AuthController::class,'register']);
         Route::post('/loginUser',[AuthController::class,'loginUser']);
         Route::get('/petowner',[AuthController::class,'petowner']);
         Route::get('/animalshelter',[AuthController::class,'animalshelter']);
         Route::get('/veterinarian',[AuthController::class,'veterinarian']);
         Route::get('/logout',[AuthController::class,'logout']);
         Route::post('/sendForgotPasswordCode',[AuthController::class,'sendForgotPasswordCode']);
         Route::post('/code_verification',[AuthController::class,'code_verification']);
         Route::post('/setNewPassword',[AuthController::class,'setNewPassword']);
Route::get('/auth/google', [AuthController::class, 'google_login'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'after_google_login'])->name('google.callback');
});


// controllers  veterinarians routes //
Route::prefix('/')->group(function (){
       

    Route::get('/static', fn() => view('Veterinarians.statistics.index'))->name('static');
    
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    
    Route::get('/veterinarians', [DoctorController::class, 'showDoctors'])->name('uservet');
    
    
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
        Route::resource('doctors', DoctorController::class);
    });
    
    // Appointment Routes
    Route::prefix('/')->group(function () {
    
        // Show all appointments (user view)
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    
        // Create appointment (booking form)
        Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    
        // Edit appointment
        Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    
        // Delete appointment
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    });
    