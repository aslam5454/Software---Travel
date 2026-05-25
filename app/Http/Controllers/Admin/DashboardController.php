<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'destinations_count' => Destination::count(),
            'hotels_count' => Hotel::count(),
            'packages_count' => Package::count(),
            'bookings_count' => Booking::count(),
            'reviews_count' => Review::count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $recentBookings = Booking::with(['user', 'bookable'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentPayments = Payment::with(['user', 'booking'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Revenue analytics for Chart.js
        $monthlyRevenue = Payment::select(
            DB::raw('sum(amount) as sum'),
            DB::raw("DATE_FORMAT(created_at, '%M') as month")
        )
        ->where('status', 'paid')
        ->groupBy('month')
        ->orderBy('created_at')
        ->get();

        $chartLabels = $monthlyRevenue->pluck('month')->toArray();
        $chartData = $monthlyRevenue->pluck('sum')->toArray();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentPayments', 'chartLabels', 'chartData'));
    }
}
