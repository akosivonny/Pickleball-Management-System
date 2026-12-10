<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        return response()->json([
            'courts' => Court::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        $court = Court::create($this->validatedCourt($request));

        return response()->json([
            'message' => 'Court added successfully.',
            'court' => $court,
        ], 201);
    }

    public function show(Request $request, Court $court): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        return response()->json(['court' => $court]);
    }

    public function update(Request $request, Court $court): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        $court->update($this->validatedCourt($request));

        return response()->json([
            'message' => 'Court updated successfully.',
            'court' => $court->fresh(),
        ]);
    }

    public function destroy(Request $request, Court $court): JsonResponse
    {
        abort_unless($request->user()->is_admin, 403);

        if ($court->bookings()->exists()) {
            return response()->json([
                'message' => 'This court has bookings and cannot be deleted.',
            ], 422);
        }

        $court->delete();

        return response()->json(['message' => 'Court deleted successfully.']);
    }

    public function customerIndex(Request $request): JsonResponse
    {
        abort_if($request->user()->is_admin, 403);

        return response()->json([
            'courts' => Court::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function bookingDetails(Request $request, Court $court): JsonResponse
    {
        abort_if($request->user()->is_admin, 403);
        abort_if($court->status !== 'active', 404);

        return response()->json([
            'court' => $court,
            'bookings' => Booking::where('court_id', $court->id)
                ->whereIn('status', ['pending', 'approved', 'confirmed'])
                ->get(['booking_date', 'start_time', 'end_time', 'status']),
        ]);
    }

    private function validatedCourt(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surface' => ['required', 'string', 'max:255'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);
    }
}
