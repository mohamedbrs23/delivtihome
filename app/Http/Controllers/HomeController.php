<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // ici tu peux charger des données réelles (services, témoignages...)
        return view('home.index');
    }

    public function services()
    {
        return view('home.services'); // à créer si nécessaire
    }

    public function devis()
    {
        return view('home.devis'); // à créer : formulaire de demande de devis
    }

    public function contact()
    {
        return view('home.contact'); // page contact
    }
}
