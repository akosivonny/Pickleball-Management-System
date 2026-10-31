<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_unless($request->user()->is_admin, 403);

        $today = now()->toDateString();

        return Inertia::render('AdminDashboard', [
            'stats' => [
                'totalCourts' => Court::count(),

                'activeCourts' => Court::where(
                    'status',
                    'active'
                )->count(),

                'todayBookings' => Booking::whereDate(
                    'booking_date',
                    $today
                )->whereNotIn('status', [
                    'cancelled',
                ])->count(),

                'totalCustomers' => User::where(
                    'is_admin',
                    false
                )->count(),

                'totalRevenue' => (float) Booking::where(
                    'payment_status',
                    'paid'
                )->sum('total_amount'),
            ],

            'recentBookings' => Booking::with([
                'user:id,name',
                'court:id,name',
            ])
                ->latest()
                ->take(6)
                ->get()
                ->map(fn (Booking $booking) => [
                    'id' => $booking->id,
                    'customer' => $booking->user?->name ?? 'Unknown',
                    'court' => $booking->court?->name ?? 'Unknown',
                    'date' => $booking->booking_date->format('M d, Y'),
                    'time' => substr($booking->start_time, 0, 5)
                        . ' - '
                        . substr($booking->end_time, 0, 5),
                    'status' => $booking->status,
                    'amount' => (float) $booking->total_amount,
                ]),
        ]);
    }
}
