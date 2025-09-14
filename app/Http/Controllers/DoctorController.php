<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * Display all doctors (Admin view)
     */
    public function index()
    {
        $doctors = Doctor::all();
        return view('Veterinarians.doctors.index', compact('doctors'));
    }

    /**
     * Show all doctors to users (frontend)
     */
    public function showDoctors()
    {
        $doctors = Doctor::all(); // fetch all doctors from DB
        return view('user.vet', compact('doctors')); // pass to view
    }

    /**
     * Show create doctor form
     */
    public function create()
    {
        return view('Veterinarians.doctors.create');
    }

    /**
     * Store a new doctor
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'img'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload with custom filename
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('images', $filename, 'public');

        $doctor = Doctor::create([
            'name' => $request->name,
            'role' => $request->role,
            'img'  => 'images/' . $filename,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }

    /**
     * Show edit doctor form
     */
    public function edit(Doctor $doctor)
    {
        return view('Veterinarians.doctors.edit', compact('doctor'));
    }

    /**
     * Update doctor
     */
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'img'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // If new image is uploaded
        if ($request->hasFile('img')) {
            // Delete old image
            if ($doctor->img && Storage::disk('public')->exists($doctor->img)) {
                Storage::disk('public')->delete($doctor->img);
            }

            // Store new image with custom filename
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('images', $filename, 'public');

            $doctor->img = 'images/' . $filename;
        }

        $doctor->name = $request->name;
        $doctor->role = $request->role;
        $doctor->save();

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    /**
     * Delete a doctor
     */
    public function destroy(Doctor $doctor)
    {
        // Delete image from storage
        if ($doctor->img && Storage::disk('public')->exists($doctor->img)) {
            Storage::disk('public')->delete($doctor->img);
        }

        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
