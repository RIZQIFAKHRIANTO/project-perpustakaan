<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.admin.reservations', compact('reservations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        $user = Auth::user();
        $buku = Buku::findOrFail($request->buku_id);

        // Check if book is available
        $activeLoans = $buku->peminjaman()->whereIn('status', ['pending', 'approved'])->count();
        if ($activeLoans >= $buku->stok) {
            return back()->with('error', 'Buku sedang tidak tersedia untuk dipinjam.');
        }

        // Check if user already has an active reservation for this book
        $existingReservation = Reservation::where('user_id', $user->id)
            ->where('buku_id', $request->buku_id)
            ->where('status', 'active')
            ->first();

        if ($existingReservation) {
            return back()->with('error', 'Anda sudah memiliki reservasi aktif untuk buku ini.');
        }

        // Check if user has reached maximum reservations (e.g., 3)
        $activeReservationsCount = Reservation::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        if ($activeReservationsCount >= 3) {
            return back()->with('error', 'Anda telah mencapai batas maksimal reservasi (3 buku).');
        }

        Reservation::create([
            'user_id' => $user->id,
            'buku_id' => $request->buku_id,
            'reservation_date' => now(),
            'expiration_date' => now()->addDays(7), // 7 days to pick up
            'status' => 'active',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Reservasi berhasil dibuat. Silakan ambil buku dalam 7 hari.');
    }

    public function show($id)
    {
        $reservation = Reservation::with(['user', 'buku'])->findOrFail($id);
        return view('dashboard.admin.reservation-detail', compact('reservation'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'status' => 'required|in:active,fulfilled,expired,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $reservation->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        // If fulfilled, create a loan record
        if ($request->status === 'fulfilled') {
            // This would trigger the loan creation process
            // For now, just update the reservation
        }

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return back()->with('success', 'Reservasi berhasil dihapus.');
    }

    public function cancel(Reservation $reservation)
    {
        // Only allow user to cancel their own reservations
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'active') {
            return back()->with('error', 'Reservasi ini tidak dapat dibatalkan.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    // API endpoint for checking book availability
    public function checkAvailability($bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        $activeLoans = $buku->peminjaman()->whereIn('status', ['pending', 'approved'])->count();
        $available = $activeLoans < $buku->stok;

        return response()->json([
            'available' => $available,
            'available_count' => max(0, $buku->stok - $activeLoans),
            'total_stock' => $buku->stok,
        ]);
    }

    // Clean up expired reservations (can be called by a scheduled job)
    public function cleanupExpired()
    {
        $expiredReservations = Reservation::active()
            ->where('expiration_date', '<', now())
            ->get();

        foreach ($expiredReservations as $reservation) {
            $reservation->markAsExpired();
        }

        return response()->json([
            'message' => 'Expired reservations cleaned up',
            'count' => $expiredReservations->count(),
        ]);
    }
}
