<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function inscrire(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        // Le rôle client est attribué par la base et le modèle User hache le mot de passe.
        $client = User::create($donnees);
        Auth::login($client);
        $request->session()->regenerate();

        return redirect()->intended(route('client.dashboard'));
    }

    public function connecter(Request $request): RedirectResponse
    {
        $identifiants = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::attempt($identifiants)) {
            return back()->withErrors(['email' => 'L’adresse e-mail ou le mot de passe est incorrect.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        if ($request->user()->role === 'admin') {
            $request->session()->forget('url.intended');

            return to_route('admin.dashboard');
        }

        return redirect()->intended(route('client.dashboard'));
    }

    public function deconnecter(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('accueil');
    }
}
