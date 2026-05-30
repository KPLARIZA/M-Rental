<?php

namespace App\Http\Controllers;

use App\Models\Gown;

class DashboardController extends Controller
{
    public function index()
    {
        $gowns = Gown::latest()->get();

        $totalGowns = Gown::count();
        $availableGowns = Gown::where('status', 'Available')->count();
        $rentedGowns = Gown::where('status', 'Rented')->count();
        $maintenanceGowns = Gown::where('status', 'Maintenance')->count();

        $totalRevenue = Gown::where('status', 'Rented')->sum('rental_price');

        $monthlyRentals = Gown::where('status', 'Rented')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        $monthlyRentalLabels = [];
        $monthlyRentalData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyRentalLabels[] = $date->format('M Y');
            $monthlyRentalData[] = Gown::where('status', 'Rented')
                ->whereMonth('updated_at', $date->month)
                ->whereYear('updated_at', $date->year)
                ->count();
        }

        $categoryBreakdown = Gown::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        return view('dashboard', compact(
            'gowns',
            'totalGowns',
            'availableGowns',
            'rentedGowns',
            'maintenanceGowns',
            'totalRevenue',
            'monthlyRentals',
            'monthlyRentalLabels',
            'monthlyRentalData',
            'categoryBreakdown'
        ));
    }
}