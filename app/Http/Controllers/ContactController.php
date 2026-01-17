<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // Tampilkan form contact
    public function showForm()
    {
        return view('contact'); // resources/views/contact.blade.php
    }

    // Proses submit contact
    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Contact::create($validated);

        return redirect('/contact')->with('success', 'Pesan berhasil dikirim!');
    }
}
