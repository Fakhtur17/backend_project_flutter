<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    /**
     * GET /api/bookings
     * Dipakai ADMIN untuk melihat semua booking.
     */
    public function index()
    {
        $bookings = Booking::with(['user', 'place', 'products'])
            ->orderBy('date_time', 'desc')
            ->get();

        return response()->json($bookings);
    }

    /**
     * POST /api/bookings
     * Dipakai USER untuk membuat booking baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'place_id'   => 'required|exists:places,id',
            'date_time'  => 'required|date',
            'people'     => 'required|integer|min:1',
            'table_name' => 'required|string',
            'products'   => 'required|array',
            // kalau mau kirim user_id dari Flutter:
            'user_id'    => 'nullable|exists:users,id',
        ]);

        // Ambil id user:
        // 1. Kalau sudah pakai auth (Sanctum / token) → pakai user yang login
        // 2. Kalau belum, pakai user_id dari request
        $userId = $request->user()?->id ?? $request->input('user_id');

        if (!$userId) {
            return response()->json([
                'message' => 'User tidak terdeteksi. Kirim user_id atau gunakan autentikasi.',
            ], 422);
        }

        // Simpan booking utama
        $booking = Booking::create([
            'place_id'   => $request->place_id,
            'user_id'    => $userId,
            'date_time'  => $request->date_time,
            'people'     => $request->people,
            'table_name' => $request->table_name,
        ]);

        // Simpan relasi produk (pivot booking_product)
        foreach ($request->products as $productId) {
            $booking->products()->attach($productId, ['quantity' => 1]);
        }

        // Kembalikan data booking lengkap (dengan relasi)
        return response()->json(
            $booking->load(['user', 'place', 'products']),
            201
        );
    }
}
