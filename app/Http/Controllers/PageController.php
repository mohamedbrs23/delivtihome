<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function guideDemenagement()
    {
        return view('pages.guide-demenagement');
    }
    public function mentionsLegales()
{
    return view('pages.mentions-legales');
}

}
