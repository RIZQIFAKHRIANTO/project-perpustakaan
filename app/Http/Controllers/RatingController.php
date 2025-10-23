<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Http\Controllers\GamificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function index()
    {
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        $ratings = Peminjaman::with(['user', 'buku'])
            ->whereNotNull('rating')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('dashboard.admin.ratingbuku', compact('ratings'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        // Check if user owns this loan
        if ($peminjaman->user_id !== Auth::user()->id) {
            return back()->with('error', 'Anda tidak memiliki akses untuk memberikan rating pada buku ini.');
        }

        // Check if book is returned
        if ($peminjaman->status !== 'sudah dikembalikan') {
            return back()->with('error', 'Anda hanya dapat memberikan rating setelah buku dikembalikan.');
        }

        $peminjaman->update([
            'rating' => $request->rating,
            'review_text' => $request->review,
        ]);

        // Award points for rating
        $gamification = new GamificationController();
        $gamification->awardPoints($peminjaman->user, 5, 'rating', 'Book rating submitted');

        return back()->with('success', 'Rating dan review berhasil disimpan.');
    }
}
