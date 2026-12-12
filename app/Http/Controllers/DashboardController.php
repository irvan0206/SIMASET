<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\Maintenance;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories   = Category::count();
        $totalLocations    = Location::count();
        $totalAssets       = Asset::count();
        $totalMaintenances = Maintenance::count();

        $latestMaintenances = Maintenance::with(['asset', 'user'])
            ->latest('maintenance_date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalLocations',
            'totalAssets',
            'totalMaintenances',
            'latestMaintenances'
        ));
    }
}