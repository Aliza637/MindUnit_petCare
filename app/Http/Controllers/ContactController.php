<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ContactMessage;


class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate the form input
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Store the message in database
        ContactMessage::create($request->all());

        // Redirect back with success message
        return back()->with('success', 'Your message has been sent successfully!');
    }
}

