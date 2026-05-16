<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\PortfolioItem;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services'  => Service::count(),
            'portfolio' => PortfolioItem::count(),
            'licenses'  => License::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
