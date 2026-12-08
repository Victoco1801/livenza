<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $currentMonth = now();
        $registeredProperties = Property::query();
        $activeProperties = Property::query()->where('status', 1);
        $visibleProperties = Property::query()->where('status', 1)->visibleWithActiveCategory();

        $stats = [
            'totalProperties' => (clone $registeredProperties)->count(),
            'availableProperties' => (clone $activeProperties)->where('property_status', 'available')->count(),
            'featuredProperties' => (clone $visibleProperties)->where('featured', true)->count(),
            'totalClients' => Client::count(),
            'activeAgents' => User::where('role', 'agent')->where('status', 1)->count(),
            'totalTransactions' => Transaction::count(),
            'salesThisMonth' => Transaction::where('transaction_type', 'sale')
                ->whereMonth('created_at', $currentMonth->month)
                ->whereYear('created_at', $currentMonth->year)
                ->sum('amount'),
            'rentsThisMonth' => Transaction::where('transaction_type', 'rent')
                ->whereMonth('created_at', $currentMonth->month)
                ->whereYear('created_at', $currentMonth->year)
                ->sum('amount'),
        ];

        $propertyStatus = [
            'available' => (clone $activeProperties)->where('property_status', 'available')->count(),
            'reserved' => (clone $activeProperties)->where('property_status', 'reserved')->count(),
            'sold' => (clone $activeProperties)->where('property_status', 'sold')->count(),
            'rented' => (clone $activeProperties)->where('property_status', 'rented')->count(),
        ];

        $recentProperties = Property::with(['mainImage', 'category', 'user'])
            ->visibleWithActiveCategory()
            ->latest()
            ->take(4)
            ->get();

        $recentTransactions = Transaction::with(['property', 'client'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'propertyStatus', 'recentProperties', 'recentTransactions'));
    }
}