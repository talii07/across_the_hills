<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'tour_guide_id' => 'required|exists:tour_guides,id',
            'visit_date' => 'required|date|after:today',
            'message' => 'nullable|string',
        ]);

        $booking = Booking::create($validated);

        return response()->json([
            'message' => 'Booking request submitted successfully',
            'booking' => $booking
        ], 201);
    }
}
