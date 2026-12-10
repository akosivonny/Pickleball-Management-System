<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    // Display the customer's bookings
    public function myBookings()
    {
        $bookings = Booking::with('court')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Customer/MyBookings', [
            'bookings' => $bookings,
        ]);
    }

    // Display the form for booking a court
    public function create(Court $court)
    {
        abort_if(auth()->user()->is_admin, 403);

        abort_if($court->status !== 'active', 404);

        return Inertia::render('Customer/BookingCreate', [
            'court' => $court,
            'bookings' => Booking::where('court_id', $court->id)
        ->whereIn('status', ['pending', 'approved', 'confirmed'])
        ->get(['booking_date', 'start_time', 'end_time', 'status']),
        ]);
    }

    // Save the customer's booking
    public function store(Request $request)
    {
        abort_if(auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $court = Court::findOrFail($validated['court_id']);

        if ($court->status !== 'active') {
            return back()->withErrors([
                'court_id' => 'This court is currently unavailable.',
            ]);
        }

        $start = strtotime($validated['start_time']);
        $end = strtotime($validated['end_time']);

        $duration = ($end - $start) / 3600;

        if ($duration <= 0) {
            return back()->withErrors([
                'end_time' => 'The end time must be later than the start time.',
            ]);
        }

        // Check for overlapping bookings on the same court and date.
        $overlapExists = Booking::where('court_id', $court->id)
            ->where('booking_date', $validated['booking_date'])
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlapExists) {
            return back()->withErrors([
                'start_time' => 'This court is already booked during that time. Please select another schedule.',
            ]);
        }

        $totalAmount = $duration * (float) $court->hourly_rate;

        Booking::create([
            'user_id' => auth()->id(),
            'court_id' => $court->id,
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'payment_status' => 'unpaid',
        ]);

        return redirect()
            ->route('customer.bookings')
            ->with('success', 'Your booking request has been submitted successfully!');
    }

// Display all bookings for admin
public function index()
{
    abort_unless(auth()->user()->is_admin, 403);

    $bookings = Booking::with(['user', 'court'])
        ->latest()
        ->get()
        ->map(function ($booking) {
            return [
                'id' => $booking->id,
                'customer' => $booking->user?->name ?? 'Unknown Customer',
                'court' => $booking->court?->name ?? 'Unknown Court',
                'booking_date' => $booking->booking_date?->format('Y-m-d'),
                'start_time' => $booking->start_time,
                'end_time' => $booking->end_time,
                'total_amount' => $booking->total_amount,
                'status' => $booking->status,
                'payment_status' => $booking->payment_status,
            ];
        });

    return Inertia::render('Admin/Bookings/Index', [
        'bookings' => $bookings,
    ]);
}

// Approve a pending booking
public function approve(Booking $booking)
{
    abort_unless(auth()->user()->is_admin, 403);

    if ($booking->status !== 'pending') {
        return back()->with('error', 'Only pending bookings can be approved.');
    }

    $booking->update([
        'status' => 'approved',
    ]);

    return back()->with('success', 'Booking approved successfully.');
}

// Reject a pending booking
public function reject(Booking $booking)
{
    abort_unless(auth()->user()->is_admin, 403);

    if ($booking->status !== 'pending') {
        return back()->with('error', 'Only pending bookings can be rejected.');
    }

    $booking->update([
        'status' => 'rejected',
    ]);

    return back()->with('success', 'Booking rejected successfully.');
}
}