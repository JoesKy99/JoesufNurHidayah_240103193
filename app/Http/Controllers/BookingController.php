<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class BookingController extends Controller
{
    // GET /bookings
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->get();
        return response()->json($bookings);
    }

    // GET /bookings/{id}
    public function show($id)
    {
        $booking = Booking::where('user_id', Auth::id())->find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }
        return response()->json($booking);
    }

    // POST /bookings
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_tempat' => 'required|string',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date',
        'status' => 'nullable|string',
        'keterangan' => 'nullable|string'
    ]);

    $validated['user_id'] = auth()->id();

    $booking = \App\Models\Booking::create($validated);

    return response()->json([
        'message' => 'Booking berhasil dibuat',
        'data' => $booking
    ], 201);
}
    // PATCH /bookings/{id}
    public function update(Request $request, $id)
    {
        $booking = Booking::where('user_id', Auth::id())->find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        $booking->update($request->only(['nama_tempat', 'tanggal_mulai', 'tanggal_selesai', 'status', 'keterangan']));

        return response()->json(['message' => 'Booking berhasil diperbarui']);
    }

    // DELETE /bookings/{id}
    public function destroy($id)
    {
        $booking = Booking::where('user_id', Auth::id())->find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan'], 404);
        }

        $booking->delete();
        return response()->json(['message' => 'Booking berhasil dihapus']);
    }
}
