<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientLoginLog;
use App\Notifications\WelcomeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class ClientAuthController extends Controller
{
    public function showRegister()
    {
        return Inertia::render('auth/ClientRegister');
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients',
            'password' => 'required|string|min:8|confirmed',
            'whatsapp' => 'nullable|string',
            'telegram_username' => 'nullable|string',
        ]);

        $client = Client::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'whatsapp' => $request->whatsapp,
            'telegram_username' => $request->telegram_username,
        ]);

        Auth::guard('client')->login($client);
        $client->notify(new WelcomeNotification());
        return redirect()->intended(route('home'))->with('message', 'Inscription réussie ! Bienvenue parmi nous.');
    }

    public function showLogin()
    {
        if (url()->previous() !== url()->current()) {
            redirect()->setIntendedUrl(url()->previous());
        }

        return Inertia::render('auth/ClientLogin');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('client')->attempt($credentials)) {
            $request->session()->regenerate();

            ClientLoginLog::create([
                'client_id' => Auth::guard('client')->id(),
                'ip_address' => $request->ip(),
                'logged_in_at' => now(),
            ]);

            return redirect()->intended('/')->with('message', 'Bienvenue ! Vous êtes connecté.');
        }

        return back()->withErrors(['email' => 'Identifiants invalides.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
