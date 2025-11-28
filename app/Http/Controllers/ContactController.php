<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Submit contact form
     */
    public function submit(ContactRequest $request)
    {
        // Send email to admin
        //Mail::to(config('contact.email'))->send(new ContactFormMail($request->validated()));

        // Send confirmation to user
        // Mail::to($request->email)->send(new ContactConfirmationMail($request->validated()));

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
