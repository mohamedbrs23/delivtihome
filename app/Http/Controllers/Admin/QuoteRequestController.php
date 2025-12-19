<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class QuoteRequestController extends Controller
{
    // Identifiants admin codés en dur
    private $adminEmail = 'delivtohom@gmail.com';
    private $adminPassword = 'delivtohom2025';

    /*****************************
     *  🔹 Actions Guest
     *****************************/

    /**
     * Stocke une nouvelle demande de devis (accessible aux guests)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'from_address' => 'required|string',
            'to_address' => 'required|string',
            'move_date' => 'required|date',
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'accept_terms' => 'accepted',

            'surface' => 'nullable|integer',
            'type_depart' => 'nullable|string',
            'type_arrivee' => 'nullable|string',
            'ascenseur_depart' => 'nullable|string',
            'ascenseur_arrivee' => 'nullable|string',
            'charge' => 'nullable|string',
            'etages_depart' => 'nullable|integer',
            'etages_arrivee' => 'nullable|integer',
            'monte_depart' => 'nullable|string',
            'monte_arrivee' => 'nullable|string',
            'formule' => 'nullable|string',
        ]);

        $data['accept_terms'] = $request->has('accept_terms') ? 1 : 0;

        $quote = QuoteRequest::create($data);

        $emailData = [
            'quote' => $quote,
            'partner' => $request->input('partner'),
            'prix_estime' => $request->input('prix_estime'),
        ];

        // Email au client
        Mail::send('emails.quote_client', $emailData, function ($message) use ($quote) {
            $message->to($quote->email, $quote->firstname)
                    ->subject('Votre demande de devis a été reçue');
        });

        // Email à l'admin
        Mail::send('emails.quote_admin', $emailData, function ($message) {
            $message->to('admin@tonsite.com', 'Admin')
                    ->subject('Nouvelle demande de devis reçue');
        });

        return redirect()->back()->with('success', 'Votre demande de devis a été envoyée !');
    }

    /*****************************
     *  🔹 Actions Admin
     *****************************/

    /**
     * Affiche le formulaire de login admin
     */
    public function loginForm()
    {
        return view('admin.login');
    }

    /**
     * Traite le formulaire de login admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($request->email === $this->adminEmail && $request->password === $this->adminPassword) {
            session(['admin_logged' => true]);
            return redirect()->route('admin.quotes.index');
        }

        return back()->withErrors(['email' => 'Identifiants incorrects.']);
    }

    /**
     * Vérifie si l'admin est connecté
     */
    private function checkAdmin()
    {
        if (!session('admin_logged')) {
            return redirect()->route('admin.login')->send();
        }
    }

    /**
     * Liste des demandes de devis (admin)
     */
    public function index()
    {
        $this->checkAdmin();

        $quotes = QuoteRequest::latest()->paginate(10);
        return view('admin.quotes.index', compact('quotes'));
    }

    /**
     * Supprime une demande de devis (admin)
     */
   public function destroy($id)
{
    $this->checkAdmin();

    $quote = QuoteRequest::findOrFail($id);
    $quote->delete();

   return redirect()
    ->route('admin.quote_requests.index')
    ->with('success', 'Demande supprimée avec succès.');

}


    /**
     * Affiche le détail d'un devis (admin)
     */
    public function show($id)
    {
        $this->checkAdmin();

        $quote = QuoteRequest::findOrFail($id);
        return view('admin.quotes.show', compact('quote'));
    }

    /**
     * Export CSV des demandes de devis (admin)
     */
    public function exportCsv()
    {
        $this->checkAdmin();

        $quotes = QuoteRequest::all();

        $csv = "ID,Nom,Prénom,Email,Téléphone,Adresse départ,Adresse arrivée,Date déménagement\n";
        foreach ($quotes as $q) {
            $csv .= "{$q->id},{$q->lastname},{$q->firstname},{$q->email},{$q->phone},{$q->from_address},{$q->to_address},{$q->move_date}\n";
        }

        $filename = 'quote_requests.csv';
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Télécharger PDF d'un devis (admin)
     */
    public function downloadPdf($id)
    {
        $this->checkAdmin();

        $quote = QuoteRequest::findOrFail($id);

        $pdf = Pdf::loadView('admin.quotes.pdf', compact('quote'));
        return $pdf->download('devis-'.$quote->id.'.pdf');
    }

    /**
     * Change le statut d'un devis (traité / non traité) (admin)
     */
    public function changeStatus($id)
    {
        $this->checkAdmin();

        $quote = QuoteRequest::findOrFail($id);
        $quote->status = $quote->status === 'traite' ? 'non_traite' : 'traite';
        $quote->save();

        return back()->with('success', 'Statut mis à jour.');
    }
}
