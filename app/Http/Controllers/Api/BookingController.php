<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function customerIndex(Request $request): JsonResponse
    {
        abort_if($request->user()->is_admin, 403);

        return response()->json([
            'bookings' => Booking::with('court')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_if($request->user()->is_admin, 403);

        $validated = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $court = Court::findOrFail($validated['court_id']);

        if ($court->status !== 'active') {
            return response()->json([
                'message' => 'This court is currently unavailable.',
                'errors' => ['court_id' => ['This court is currently unavailable.']],
            ], 422);
        }

        $overlapExists = Booking::where('court_id', $court->id)
            ->where('booking_date', $validated['booking_date'])
            ->whereIn('status', ['pending', 'approved', 'confirmed'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlapExists) {
            return response()->json([
                'message' => 'This court is already booked during that time. Please select another schedule.',
                'errors' => ['start_time' => ['This court is already booked during that time. Please select another schedule.']],
            ], 422);
        }

        $start = strtotime($validated['start_time']);
        $end = strtotime($validated['end_time']);
        $duration = ($end - $start) / 3600;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'court_id' => $court->id,
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'status' => 'pending',
            'total_amount' => $duration * (float) $court->hourly_rate,
            'payment_status' => 'unpaid',
        ]);

        return response()->json([
            'message' => 'Your booking request has been submitted successfully!',
            'booking' => $booking,
        ], 201);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        $bookings = Booking::with(['user', 'court'])
            ->latest()
            ->get()
            ->map(fn (Booking $booking) => [
                'id' => $booking->id,
                'customer' => $booking->user?->name ?? 'Unknown Customer',
                'court' => $booking->court?->name ?? 'Unknown Court',
                'booking_date' => $booking->booking_date?->format('Y-m-d'),
                'start_time' => $booking->start_time,
                'end_time' => $booking->end_time,
                'total_amount' => $booking->total_amount,
                'status' => $booking->status,
                'payment_status' => $booking->payment_status,
            ]);

        return response()->json(['bookings' => $bookings]);
    }

    public function approve(Request $request, Booking $booking): JsonResponse
    {
        return $this->updateStatus($request, $booking, 'approved');
    }

    public function reject(Request $request, Booking $booking): JsonResponse
    {
        return $this->updateStatus($request, $booking, 'rejected');
    }

    private function updateStatus(Request $request, Booking $booking, string $status): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Only pending bookings can be '.$status.'.',
            ], 422);
        }

        $booking->update(['status' => $status]);

        return response()->json([
            'message' => 'Booking '.$status.' successfully.',
        ]);
    }
}
