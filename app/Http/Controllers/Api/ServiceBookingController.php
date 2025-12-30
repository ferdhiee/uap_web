<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceBooking;
use App\Models\WellnessService;

class ServiceBookingController extends Controller
{
    /**
     * GET /api/dashboard/bookings
     */
    public function index()
    {
        $bookings = ServiceBooking::with(['user', 'service'])->get();

        return response()->json([
            'status' => true,
            'data' => $bookings
        ]);
    }

    /**
     * POST /api/dashboard/bookings
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id'   => 'required|exists:wellness_services,id',
            'booking_date' => 'required|date'
        ]);

        $booking = ServiceBooking::create([
            'user_id'      => auth()->id(),
            'service_id'   => $request->service_id,
            'booking_date' => $request->booking_date,
            'status'       => 'pending'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ], 201);
    }

    /**
     * GET /api/dashboard/bookings/{id}
     */
    public function show($id)
    {
        $booking = ServiceBooking::with(['user', 'service'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $booking
        ]);
    }

    /**
     * PUT /api/dashboard/bookings/{id}
     */
    public function update(Request $request, $id)
    {
        $booking = ServiceBooking::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $booking->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status booking diperbarui',
            'data' => $booking
        ]);
    }

    /**
     * DELETE /api/dashboard/bookings/{id}
     */
    public function destroy($id)
    {
        $booking = ServiceBooking::findOrFail($id);
        $booking->delete();

        return response()->json([
            'status' => true,
            'message' => 'Booking berhasil dihapus'
        ]);
    }
}
