<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourtController extends Controller
{
    /**
     * Display all courts.
     */
    public function index()
    {
        $courts = Court::orderBy('id', 'desc')->get();

        return Inertia::render('Courts/Index', [
            'courts' => $courts,
        ]);
    }

    /**
     * Show the form for creating a court.
     */
    public function create()
    {
        return Inertia::render('Courts/Create');
    }

    /**
     * Store a new court.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surface' => ['required', 'string', 'max:255'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);

        Court::create($validated);

        return redirect()
            ->route('courts.index')
            ->with('success', 'Court added successfully.');
    }

    /**
     * Display one court.
     */
    public function show(Court $court)
    {
        return Inertia::render('Courts/Show', [
            'court' => $court,
        ]);
    }

    /**
     * Show the form for editing a court.
     */
    public function edit(Court $court)
    {
        return Inertia::render('Courts/Edit', [
            'court' => $court,
        ]);
    }

    /**
     * Update an existing court.
     */
    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surface' => ['required', 'string', 'max:255'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);

        $court->update($validated);

        return redirect()
            ->route('courts.index')
            ->with('success', 'Court updated successfully.');
    }

    /**
     * Delete a court.
     */
    public function destroy(Court $court)
    {
        if ($court->bookings()->exists()) {
            return redirect()
                ->route('courts.index')
                ->with('error', 'This court has bookings and cannot be deleted.');
        }

        $court->delete();

        return redirect()
            ->route('courts.index')
            ->with('success', 'Court deleted successfully.');
    }
}