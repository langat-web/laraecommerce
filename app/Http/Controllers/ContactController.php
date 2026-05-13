<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'message' => 'required|string|max:1000',
        ]);

        // Save to database only
        Contact::create($validated);


        // Optional: Send email notification
        Mail::raw("Message from: {$validated['name']} ({$validated['email']}, {$validated['phone']})\n\n{$validated['message']}", function ($mail) {
            $mail->to('langatemmanuel037@gmail.com')
                ->subject('New Contact Form Message');
        });

        return back()->with('success', 'Your message has been sent successfully!');
    }
}