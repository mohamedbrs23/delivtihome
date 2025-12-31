<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;


class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

  
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
        'g-recaptcha-response' => 'required',
    ]);
    // Vérification reCAPTCHA
$response = Http::asForm()->post(
    'https://www.google.com/recaptcha/api/siteverify',
    [
        'secret' => env('RECAPTCHA_SECRET_KEY'),
        'response' => $request->input('g-recaptcha-response'),
        'remoteip' => $request->ip(),
    ]
);

$result = $response->json();

if (!($result['success'] ?? false)) {
    return back()->withErrors([
        'g-recaptcha-response' => 'Veuillez confirmer que vous n’êtes pas un robot.',
    ])->withInput();
}


    $adminEmail = config('admin.email');
    $adminPassword = config('admin.password');

if (
    $request->email === $adminEmail &&
    Hash::check($request->password, $adminPassword)
) {
    // Regénère l'ID de session pour éviter fixation
    $request->session()->regenerate();

    // Stocke les informations pour renforcer la session
    session([
        'admin_logged' => true,
        'admin_ip' => $request->ip(),
        'admin_agent' => $request->userAgent(),
    ]);

    return redirect()->route('admin.quote_requests.index');
}

    return back()->withErrors([
        'email' => 'Identifiants incorrects.',
    ]);
}

   public function logout(Request $request)
{
    // Détruit complètement la session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login');
}


    public function dashboard()
    {
        $quotes_total = QuoteRequest::count();
        $quotes_new = QuoteRequest::where('processed', 0)->count();
        $quotes = QuoteRequest::latest()->take(10)->get();

        // Si la table existe
        $visits_total = \DB::table('site_visits')->count();
        $visits_today = \DB::table('site_visits')
            ->whereDate('created_at', now())
            ->count();

        return view('admin.dashboard', compact(
            'quotes_total',
            'quotes_new',
            'quotes',
            'visits_total',
            'visits_today'
        ));
    }
   public static function checkAdminSession()
{
    if (
        !session()->has('admin_logged') ||
        session('admin_ip') !== request()->ip() ||
        session('admin_agent') !== request()->userAgent()
    ) {
        // Détruit la session au cas où
        session()->flush();
        abort(403, 'Accès interdit');
    }
}

}
