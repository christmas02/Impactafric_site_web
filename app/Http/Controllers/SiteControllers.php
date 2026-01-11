<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class SiteControllers extends Controller
{
    public function homePage()
    {
        return view('pages/home');
    }

    public function agencePage()
    {
        return view('pages/agence');
    }

    public function servicesPage()
    {
        return view('pages/services');
    }

    public function realisationsPage()
    {
        return view('pages/realisations');
    }

    public function blogPage()
    {
        return view('pages/blog');
    }

    public function contactPage()
    {
        return view('pages/contact');
    }

    public function devisPage()
    {
        return view('pages/devis');
    }

    public function applicationPage()
    {
        return view('pages/application');
    }

    public function conceptionPage()
    {
        return view('pages/devis');
    }

    public function communicationPage()
    {
        return view('pages/devis');
    }

}
