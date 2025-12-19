<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactMail;

use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
    public function index()
    {
        return view('home.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|min:3',
            'email'   => 'required|email',
            'phone'   => 'required',
            'message' => 'required|min:5',
        ]);

        // 1️⃣ Enregistrement en BDD
        $msg = ContactMessage::create($request->all());

        // 2️⃣ Envoi email admin
        Mail::to('contact@votresite.com')->send(new ContactMail($msg->toArray()));

        // 3️⃣ Message flash
        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès !');
    }
}
