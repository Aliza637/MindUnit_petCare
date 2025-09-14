<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Display a listing of appointments
    public function index()
    {
        $appointments = Appointment::with('doctor')->get();
        return view('Veterinarians.appointment.index', compact('appointments'));
        
    }

    // Show the form for creating a new appointment
    public function create()
    {
        // Return the view for creating an appointment
        return view('appointment.create');
    }

    // Store a newly created appointment in the database
    public function store(Request $request)
    {
        // Validate incoming request data
        $request->validate([
            'owner_name'  => 'required|string|max:255',
            'owner_email' => 'required|email|max:255',
            'owner_phone' => 'required|string|max:20',
            'pet_name'    => 'required|string|max:255',
            'pet_type'    => 'required|string|max:50',
            'pet_age'     => 'required|numeric|min:0',
            'message'     => 'nullable|string',
            'status'      => 'nullable|in:Pending,Accepted,Rejected',  // Optional, will default to 'Pending' if not provided
        ]);

        // Set default status to 'Pending' if not provided in the request
        $status = $request->input('status', 'Pending');

        // Create a new appointment
        Appointment::create(array_merge($request->all(), ['status' => $status]));

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Appointment booked successfully.');
    }

    // Show the form for editing an existing appointment
    public function edit(Appointment $appointment)
    {
        // Return the view for editing the appointment with the appointment data
        return view('Veterinarians.appointment.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'owner_name'  => 'required|string|max:255',
            'owner_email' => 'required|email|max:255',
            'owner_phone' => 'required|string|max:20',
            'pet_name'    => 'required|string|max:255',
            'pet_type'    => 'required|string|max:50',
            'pet_age'     => 'required|numeric|min:0',
            'message'     => 'nullable|string',
            'status'      => 'required|in:Pending,Accepted,Rejected',
        ]);
    
        $appointment->update($request->all());
    
        return redirect()->route('appointments.edit', $appointment->id)
                         ->with('success', 'Appointment updated successfully.');
    }
    

    // Remove the specified appointment from the database
    public function destroy(Appointment $appointment)
    {
        // Delete the appointment
        $appointment->delete();

        // Redirect to the index page with a success message
        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment deleted successfully.');
    }
}
