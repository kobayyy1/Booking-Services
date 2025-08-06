<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class dashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', Booking::STATUS_PENDING)->count();
        $confirmedBookings = Booking::where('status', Booking::STATUS_CONFIRMED)->count();
        $completedBookings = Booking::where('status', Booking::STATUS_COMPLETED)->count();
        $totalUsers = User::count();
        $todayBookings = Booking::whereDate('booking_date', today())->count();
        $monthlyRevenue = Booking::where('status', Booking::STATUS_COMPLETED)->where('payment_status',Booking::PAYMENT_PAID)
            ->whereMonth('created_at', now()->month)
            ->sum('total_price');

        // Recent bookings
        $recentBookings = Booking::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Booking status distribution
        $statusDistribution = [
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'in_progress' => Booking::where('status', Booking::STATUS_IN_PROGRESS)->count(),
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'cancelled' => Booking::where('status', Booking::STATUS_CANCELLED)->count(),
        ];

        // Monthly booking chart data (last 6 months)
        $monthlyBookings = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyBookings[$date->format('M Y')] = Booking::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return view('admin.layouts.pages.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings',
            'totalUsers',
            'todayBookings',
            'monthlyRevenue',
            'recentBookings',
            'statusDistribution',
            'monthlyBookings'
        ));
    }
}
