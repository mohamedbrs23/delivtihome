<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\QuoteRequest;

class AdminAuthController extends Controller
{
    private $adminEmail = 'delivtohom@gmail.com';
    private $adminPassword = 'delivtohom2025';

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Connexion via credentials hardcodés
        if ($request->email === $this->adminEmail && $request->password === $this->adminPassword) {
            // On peut utiliser session manuelle si tu ne veux pas de guard
            session(['admin_logged' => true]);
            return redirect('/admin/quote-requests');
        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects.'
        ]);
    }

    public function logout()
    {
        // Supprime la session admin
        session()->forget('admin_logged');
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        // Total demandes
        $quotes_total = QuoteRequest::count();
        $quotes_new = QuoteRequest::where('processed', 0)->count();
        $quotes = QuoteRequest::latest()->take(10)->get();

        // Visites du site : à adapter selon ton tracking
        $visits_total = \DB::table('site_visits')->count();
        $visits_today = \DB::table('site_visits')->whereDate('created_at', now())->count();

        return view('admin.dashboard', compact(
            'quotes_total', 'quotes_new', 'quotes', 'visits_total', 'visits_today'
        ));
    }
}
