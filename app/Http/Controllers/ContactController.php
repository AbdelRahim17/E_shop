<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'copy' => 'nullable|boolean'
        ]);

        // هنا ممكن ترسل إيميل
        // Mail::to('info@eshop.com')->send(new ContactMail($request->all()));

        // لو اختار ياخد نسخة
        if ($request->copy) {
            // Mail::to($request->email)->send(new ContactMail($request->all()));
        }

        return redirect()->route('contact')
            ->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}