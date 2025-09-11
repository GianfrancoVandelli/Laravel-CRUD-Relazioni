<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Mostra il form di registrazione
    public function showRegisterForm()
    {
        return view('pages.register');
    }

    // Gestisce la registrazione (demo finta - senza DB)
    public function register(Request $request)
    {
        // Validazione base
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Qui dovresti salvare utente nel database!
        // Demo: redirect a benvenuto con messaggio
        return redirect()->route('welcome')->with('success', 'Registrazione completata!');
    }
}