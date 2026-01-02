<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Envoi mail (configuration mail dans .env requise)
        Mail::raw($data['message'], function ($message) use ($data) {
            $message->to('julessogadji789@gmail.com')
                ->subject('Nouveau message depuis le site FUN HIGH DIGITAL')
                ->from($data['email'], $data['nom']);
        });

        return back()->with('success', 'Merci pour votre message, nous vous répondrons rapidement.');
    }
}
