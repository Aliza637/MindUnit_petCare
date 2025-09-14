<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\web_users;
use App\Models\petOwnerProfileData;
use App\Models\pet_healthcare_records;
use App\Models\animals_shelter_profile_data;
use App\Models\adoptions;
use App\Models\add_pets;
use App\Models\feedback_about_doctor;
use App\Models\pet_profile_data;
use App\Models\pet_documents_records;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendCodeEmail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use DB;
class AuthController extends Controller
{
    function register(Request $request){
      $valid_data=$request->validate([
'name'=>'required|regex:/^[a-zA-Z ]+$/',
'email'=>'required|email|unique:web_users,email',
'password'=>'required|max:15|min:6',
'password_confirmation'=>'required|same:password',

    ]);
    if($valid_data){
$user=new web_users;
$user->name=$request->input('name');
$user->email=$request->input('email');
$user->password=Hash::make($request->input('password'));
if($user->save()){
        return redirect('login')->with('success','Congratulations, Your Account Has Been Created. Login to accesss your account.');
}
    }
    }



    function loginUser(Request $request){
$valid_data=$request->validate([
'email'=>'required|email',
'password'=>'required'

    ]);
    $user=web_users::where('email',$request->input('email'))->first();
if($user){
    $user_password= $user->password;

if(Hash::check($request->input('password'),$user_password)){

session()->put('user_id',$user->id);
session()->put('user_name',$user->name);
session()->put('user_email',$user->email);
if( $user->role==null){
return redirect('/role');
}
elseif( $user->role=='Pet Owner'){
$owner=petOwnerProfileData::where('email',session()->get('user_email'))->first();
if($owner){
$owner->owner_name=session()->get('user_name');
$owner->email=session()->get('user_email');
$owner->owner_name=session()->get('user_name');
$owner->owner_id=session()->get('user_id');
if($owner->save()){
    return redirect('ownerDashboard');

}
else{
    return back()->with('danger','An Unknown Error Occurred. Please Try Again');

}
}
else{
    $owner=new petOwnerProfileData;
    $owner->owner_name=session()->get('user_name');
    $owner->email=session()->get('user_email');
    $owner->owner_name=session()->get('user_name');
    $owner->owner_id=session()->get('user_id');
    if($owner->save()){
        return redirect('ownerDashboard');
    
    }
    else{
        return back()->with('danger','An Unknown Error Occurred. Please Try Again');
    
    }
}
}
elseif( $user->role=='Animals Shelter'){
return redirect('animalsdashboard');
}
elseif( $user->role=='veterinarian'){
return redirect('/veterinariansview');
}
}
else{
        return back()->with('danger','You have entered an invalid password');
}




}
else{
      return back()->with('danger',"We couldn't find an account with that email");
}
   



}

function animalshelter(){
$user=web_users::where('id',session()->get('user_id'))->first();
$user->role='Animals Shelter';
if($user->save()){
    return redirect('animalsdashboard');
}

}
function petowner(){
$user=web_users::where('id',session()->get('user_id'))->first();
$user->role='Pet Owner';
if($user->save()){
    $owner=petOwnerProfileData::where('email',session()->get('user_email'))->first();
if($owner){
$owner->owner_name=session()->get('user_name');
$owner->email=session()->get('user_email');
$owner->owner_name=session()->get('user_name');
$owner->owner_id=session()->get('user_id');
if($owner->save()){
    return redirect('ownerDashboard');

}
else{
    return back()->with('danger','An Unknown Error Occurred. Please Try Again');

}
}
else{
    $owner=new petOwnerProfileData;
    $owner->owner_name=session()->get('user_name');
    $owner->email=session()->get('user_email');
    $owner->owner_name=session()->get('user_name');
    $owner->owner_id=session()->get('user_id');
    if($owner->save()){
        return redirect('ownerDashboard');
    
    }
    else{
        return back()->with('danger','An Unknown Error Occurred. Please Try Again');
    
    }
}
    return redirect('/');
}

}
function veterinarian(){
$user=web_users::where('id',session()->get('user_id'))->first();
$user->role='veterinarian';
if($user->save()){
    return redirect('/veterinariansview');
}

}
function logout(){
    session()->forget('user_id');
session()->forget('user_name');
session()->forget('user_email');
return redirect('/');
}


function google_login(){
    return Socialite::driver('google')->redirect();
}

function after_google_login()
{
    try {
        $googleUser = Socialite::driver('google')->user();

     
        $user = web_users::where('email', $googleUser->getEmail())->first();

        if (!$user) {
         
            $user = new web_users;
            $user->name = $googleUser->getName();
            $user->email = $googleUser->getEmail();
            $user->password = Hash::make(uniqid()); 
            $user->save();
        }

     
        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);
        session()->put('user_email', $user->email);

  
        if ($user->role == null) {
            return redirect('/role');
        } elseif ($user->role == 'Pet Owner') {
            return redirect('ownerDashboard');
        } elseif ($user->role == 'Animals Shelter') {
            return redirect('animalsdashboard');
        } elseif ($user->role == 'veterinarian') {
            return redirect('/veterinariansview');
        }

        return redirect('/');

    } catch (\Exception $e) {
        return redirect('/login')->with('danger', 'Google login failed: ' . $e->getMessage());
    }
}
function sendForgotPasswordCode(Request $request){
    $valid_data=$request->validate([
        'email'=>'required|email'
        
            ]);
            $user = web_users::where('email', $request->input('email'))->first();
            if( $user){
           $code=rand(10000,50000);
           session()->put('reset_code',$code);
           session()->put('reset_email', $request->input('email'));
              
$details=[
'title'=>'Password Reset Code for Your Account',
'message'=>'Dear User,
We received a request to reset your password. To proceed, please use the verification code below:

Your Verification Code:' .
$code
.
'

. If you didn’t request a password reset, you can safely ignore this email.



If you need any further assistance, feel free to reach out to our support team.

Best regards,
The PetCare Team',

];
Mail::to($request->input('email'))->send(new sendCodeEmail($details));

                return redirect('verifyCode')->with('success','A verification code has been sent to your email address.');
            }

else{
    return back()->with('danger',"We couldn't find an account with that email");

            
}

}
function code_verification(Request $request){
    $valid_data=$request->validate([
   
        'verification_code'=>'required',

        
            ]);
$user_code=$request->input('verification_code');
$reset_code=session()->get('reset_code');
if($user_code==$reset_code){
    return redirect('resetPassword');
}
else{
    return back()->with('danger','You Have Enetered An Invalid Code');
}
}

function setNewPassword(Request $request){
    $valid_data=$request->validate([
   
        'password'=>'required|max:15|min:6',
        'password_confirmation'=>'required|same:password',
        
            ]);
        $newPassword= $request->input('password');
 $user=web_users::where('email',session()->get('reset_email'))->first();
        $user->password=Hash::make($newPassword);
        if($user->save()){
            return redirect('login')->with('success','Your password has been reset successfully. Please log in with your new password.');
        }
    
else{
return back()->with('danger','An Unknown Error Occurred. Please Try Again');
}
}

function owner_profile_data(Request $request){

    $valid_data=$request->validate([
        'owner_name'=>'required|regex:/^[a-zA-Z ]+$/',
        'email'=>'required|email',
        'number'=>'nullable|numeric',
        'address'=>'nullable|string',
        'number_of_pets'=>'nullable|string',
        'owner_img'=>'nullable|image',
        
            ]);
    $ownerData=petOwnerProfileData::where('owner_id',session()->get('user_id'))->first();
    $ownerData->owner_name=$request->input('owner_name');
    $ownerData->email=$request->input('email');
    $ownerData->number=$request->input('number');
    $ownerData->address=$request->input('address');
    $ownerData->number_of_pets=$request->input('number_of_pets');
    if($request->has('owner_img')){
   
        $ownerData->owner_img=$request->file('owner_img')->getClientOriginalName();
        $request->file('owner_img')->move(public_path('images/ownerImages/'),$ownerData->owner_img) ;
    }
    
    if($ownerData->save()){
        return back()->with('success','Owner Profile Updated Successfully');
    }
    else{
        return back()->with('danger','Failed to Update Owner Profile Successfully');

    }

}

function add_pet_health_record(Request $request){

    $valid_data=$request->validate([
        'pet_name'=>'required|regex:/^[a-zA-Z ]+$/',
        'date'=>'required|date',
        'type'=>'required|string',
        'description'=>'required|string'
        
            ]);
            $petHealthData= new pet_healthcare_records;
    $petHealthData->pet_name=$request->input('pet_name');
    $petHealthData->date=$request->input('date');
    $petHealthData->type=$request->input('type');
    $petHealthData->description=$request->input('description');
    $petHealthData->owner_id=session()->get('user_id');
    if($petHealthData->save()){
        return back()->with('success','Pet Health Care Info Added Successfully');
    }
    else{
        return back()->with('danger','Failed to Add Pet Health Care Info Successfully');

    }
}
function delete_pet_health_record($id){
    $petHealthData= pet_healthcare_records::destroy($id);
    return back()->with('success','Pet Health Care Info Deleted Successfully');
}
function update_pet_health_record(Request $request, $id){
    $valid_data = $request->validate([
        'pet_name' => 'nullable|regex:/^[a-zA-Z ]+$/',
        'date' => 'nullable|date',
        'type' => 'nullable|string',
        'description' => 'nullable|string',
    ]);

    $petHealthData = pet_healthcare_records::find($id);

 
    if ($petHealthData) {
        $petHealthData->pet_name = $request->input('pet_name') ?? $petHealthData->pet_name;
        $petHealthData->date = $request->input('date') ?? $petHealthData->date;
        $petHealthData->type = $request->input('type') ?? $petHealthData->type;
        $petHealthData->description = $request->input('description') ?? $petHealthData->description;

        $petHealthData->owner_id = session()->get('user_id');

        if ($petHealthData->save()) {
            return back()->with('success', 'Pet Health Care Info Updated Successfully');
        } else {
            return back()->with('danger', 'Failed to Update Pet Health Care Info Successfully');
        }
    } else {
        return back()->with('danger', 'Pet Health Care Record Not Found');
    }
}


function  add_pet_document(Request $request){
    $valid_data=$request->validate([
        'document'=>'required|file',
        'category'=>'required|string',
        
            ]);
            $petDocData= new pet_documents_records;
            if($request->has('document')){
   
                $petDocData->document=$request->file('document')->getClientOriginalName();
                $request->file('document')->move(public_path('images/petDocuments/'),$petDocData->document) ;
            }
   
    $petDocData->category=$request->input('category');
 
    $petDocData->owner_id=session()->get('user_id');
    if($petDocData->save()){
        return back()->with('success','Pet Document Updated Successfully');
    }
    else{
        return back()->with('danger','Failed to Update Pet Document Successfully');

    }
}
function delete_pet_document($id){
    $petHealthData= pet_documents_records::destroy($id);
    return back()->with('success','Pet Document Deleted Successfully');
}
function update_pet_document(Request $request, $id){
    $valid_data = $request->validate([
        'document' => 'nullable|file',
        'category' => 'nullable|string',
     
    ]);

    $petDocData = pet_documents_records::find($id);

 
    if ($petDocData) {
        if($request->has('document')){
   
            $petDocData->document=$request->file('document')->getClientOriginalName();
            $request->file('document')->move(public_path('images/petDocuments/'),$petDocData->document) ;
        }
        $petDocData->category = $request->input('category') ?? $petHealthData->date;


        $petDocData->owner_id = session()->get('user_id');

        if ($petDocData->save()) {
            return back()->with('success', 'Pet Document Updated Successfully');
        } else {
            return back()->with('danger', 'Failed to Update Pet Document Successfully');
        }
    } else {
        return back()->with('danger', 'Pet Document Record Not Found');
    }
}

function pet_profile_data(Request $request){
    $valid_data = $request->validate([
        'pet_name' => 'required|regex:/^[a-zA-Z ]+$/',
        'pet_age' => 'required|numeric',
        'pet_breed' => 'required|string',
        'pet_color' => 'nullable|string',
        'pet_weight' => 'nullable|string',
        'pet_medical_history' => 'nullable|string',
        'pet_img' => 'nullable|image',
    ]);

    $petData = pet_profile_data::where('owner_id', session()->get('user_id'))->first();

    if ($petData) {
      
        $petData->pet_name = $request->input('pet_name');
        $petData->pet_age = $request->input('pet_age');
        $petData->pet_breed = $request->input('pet_breed');
        $petData->pet_color = $request->input('pet_color');
        $petData->pet_weight = $request->input('pet_weight');
        if($request->has('pet_img')){
   
            $petData->pet_img=$request->file('pet_img')->getClientOriginalName();
            $request->file('pet_img')->move(public_path('images/petImages/'),$petData->pet_img) ;
        }
        $petData->pet_medical_history = $request->input('pet_medical_history');

        if ($petData->save()) {
            return back()->with('success', 'Pet Profile Updated Successfully');
        } else {
            return back()->with('danger', 'Failed to Update Pet Profile');
        }
    } else {
       
        $petData = new pet_profile_data;
        $petData->owner_id = session()->get('user_id'); 
        $petData->pet_name = $request->input('pet_name');
        $petData->pet_age = $request->input('pet_age');
        $petData->pet_breed = $request->input('pet_breed');
        $petData->pet_color = $request->input('pet_color');
        $petData->pet_weight = $request->input('pet_weight');
        $petData->pet_medical_history = $request->input('pet_medical_history');
        if($request->has('pet_img')){
   
            $petData->pet_img=$request->file('pet_img')->getClientOriginalName();
            $request->file('pet_img')->move(public_path('images/petImages/'),$petData->pet_img) ;
        }
        

        if ($petData->save()) {
            return back()->with('success', 'Pet Profile Created Successfully');
        } else {
            return back()->with('danger', 'Failed to Create Pet Profile');
        }
    }
}
function add_feedback(Request $request){
    $valid_data = $request->validate([
        'owner_name' => 'required|regex:/^[a-zA-Z ]+$/',
        'owner_email' => 'required|email',
        'doctor_name' => 'required|regex:/^[a-zA-Z ]+$/',
        'rating' => 'required|string',
        'feedback' => 'required|string|max:191',
    ]);

    $feedback= new feedback_about_doctor;

 
 
        $feedback->owner_name = $request->input('owner_name') ?? $feedback->owner_name;
        $feedback->owner_email = $request->input('owner_email') ?? $feedback->owner_email;
        $feedback->doctor_name = $request->input('doctor_name') ?? $feedback->doctor_name;
        $feedback->rating = $request->input('rating') ?? $feedback->rating;
        $feedback->feedback = $request->input('feedback') ?? $feedback->feedback;

        $feedback->owner_id = session()->get('user_id');

        if ($feedback->save()) {
            return back()->with('success', 'Feedback Added Successfully');
        } else {
            return back()->with('danger', 'Failed to add feedback ');
        }
    } 
    function add_shelter_profile_data(Request $request){

        $valid_data=$request->validate([
            'shelter_name'=>'required|regex:/^[a-zA-Z ]+$/',
            'shelter_email'=>'required|email',
            'shelter_number'=>'nullable|numeric',
            'shelter_address'=>'nullable|string',
            'shelter_img'=>'nullable|image',
            
                ]);
        $shelterData=animals_shelter_profile_data::where('shelter_admin_id',session()->get('user_id'))->first();
      
      
      if($shelterData)
      {
        $shelterData->shelter_name=$request->input('shelter_name');
        $shelterData->shelter_email=$request->input('shelter_email');
        $shelterData->shelter_number=$request->input('shelter_number');
        $shelterData->shelter_address=$request->input('shelter_address');
      
        if($request->has('shelter_img')){
       
            $shelterData->shelter_img=$request->file('shelter_img')->getClientOriginalName();
            $request->file('shelter_img')->move(public_path('images/shelterImages/'),$shelterData->shelter_img) ;
        }
        
        if($shelterData->save()){
            return back()->with('success','Shelter Profile Updated Successfully');
        }
        else{
            return back()->with('danger','Failed to Update Shelter Profile ');
    
        }
      }  
    else{
        $shelterData=new animals_shelter_profile_data;
      

        $shelterData->shelter_name=$request->input('shelter_name');
        $shelterData->shelter_email=$request->input('shelter_email');
        $shelterData->shelter_number=$request->input('shelter_number');
        $shelterData->shelter_address=$request->input('shelter_address');
        $shelterData->shelter_admin_id=session()->get('user_id');
        if($request->has('shelter_img')){
       
            $shelterData->shelter_img=$request->file('shelter_img')->getClientOriginalName();
            $request->file('shelter_img')->move(public_path('images/shelterImages/'),$shelterData->shelter_img) ;
        }
        
        if($shelterData->save()){
            return back()->with('success','Shelter Profile Updated Successfully');
        }
        else{
            return back()->with('danger','Failed to Update Shelter Profile ');
    
        }
    }
    }
    function add_pets(Request $request){
        $valid_data=$request->validate([
            'pet_name'=>'required|regex:/^[a-zA-Z ]+$/',
            'pet_age'=>'required|numeric',
            'pet_breed'=>'required|string',
            'pet_health_status'=>'required|string',
            'pet_other_details'=>'required|string',
            'pet_image'=>'required|image',
            
                ]);
        $petData=new add_pets;
   
      

        $petData->pet_name=$request->input('pet_name');
        $petData->pet_age=$request->input('pet_age');
        $petData->pet_breed=$request->input('pet_breed');
        $petData->pet_health_status=$request->input('pet_health_status');
        $petData->pet_other_details=$request->input('pet_other_details');
        $petData->pet_other_details=$request->input('pet_other_details');
        $petData->shelter_admin_id=session()->get('user_id');
        if($request->has('pet_image')){
       
            $petData->pet_image=$request->file('pet_image')->getClientOriginalName();
            $request->file('pet_image')->move(public_path('images/petImages/'),$petData->pet_image) ;
        }
        
        if($petData->save()){
            return back()->with('success','Shelter Profile Updated Successfully');
        }
        else{
            return back()->with('danger','Failed to Update Shelter Profile ');
    
        }
   

    }
    function adoption_request($id,Request $request){
    $adoption=new adoptions;
   $animal=add_pets::find($id);
  $adopter=web_users::find(session()->get('user_id'));
  $adoption->adopter_name=$adopter->name;
  $adoption->adopter_email=$adopter->email;
  $adoption->adopter_id= $adopter->id;
  $adoption->animal_name=$animal->pet_name;
  $adoption->animal_id=$animal->id;
  $adoption->status="Pending";
  if($adoption->save()){
    return back()->with('success','Adoption Requested Successfully');
}
else{
    return back()->with('danger','Failed to Request Adoption ');

}
    }
    function update_adoption_status($id,Request $request){
   
        $update=adoptions::find($id);
        $update->status= $request->input('status');
        if($update->save()){
            return back()->with('success','Adoption Request is on  ' . $request->input('status') . ' Successfully');
        }
        else{
            return back()->with('danger','Failed to' . $request->input('status') .' Request ');
        
        }
    }
}


