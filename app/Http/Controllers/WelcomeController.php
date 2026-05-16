<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\SiteSetting;

class WelcomeController extends Controller
{
    public function index()
    {
        $services  = Service::active()->ordered()->get();
        $portfolio = PortfolioItem::active()->ordered()->get();
        $licenses  = License::active()->ordered()->get();
        $settings  = SiteSetting::getAllAsArray();

        return view('welcome', compact('services', 'portfolio', 'licenses', 'settings'));
    }
}
