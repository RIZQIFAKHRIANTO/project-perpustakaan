<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;
use App\Models\Peminjaman;
use App\Models\User;
use App\Http\Controllers\GamificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function logpinjamadmin(){
         if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $pinjams=Peminjaman::latest()->paginate(10);
        $users=User::all();
        $bukus=Buku::all();
        return view('dashboard.admin/logpeminjaman', compact(['pinjams', 'users', 'bukus']));
    }

    public function logpinjamguru(){
         if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $pinjams=Peminjaman::latest()->paginate(10);
        $users=User::all();
        $bukus=Buku::all();
        return view('dashboard.guru/logpeminjaman', compact(['pinjams', 'users', 'bukus']));
    }
    public function logpinjamsiswa(){
         if(Auth::user()->role != 'siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
    
        $userid=Auth::user()->id;
        $pinjamuser = Peminjaman::where('user_id');
        $pinjams=Peminjaman::where('user_id', $userid)->latest()->paginate(10);
        
        $users=User::all();
        $bukus=Buku::all();
        return view('dashboard.siswa/logpeminjaman', compact(['pinjams', 'users', 'bukus']));
    }


    public function requestPinjam(string $id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->stok_buku < 1) {
            return back()->with('error', 'Stok buku habis, tidak dapat meminjam buku.');
        }

        // Check if user already has pending request for this book
        $existingRequest = Peminjaman::where('user_id', Auth::user()->id)
            ->where('buku_id', $buku->id)
            ->where('status_approval', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Anda sudah memiliki request peminjaman untuk buku ini yang sedang menunggu approval.');
        }

        Peminjaman::create([
            'user_id' => Auth::user()->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'belum dikembalikan',
            'status_approval' => 'pending',
            'tanggal_request' => now(),
        ]);

        return back()->with('success', 'Request peminjaman buku berhasil dikirim. Menunggu approval admin.');
    }

    public function approvePinjam(string $id, Request $request)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $action = $request->input('action');
        $catatan = $request->input('catatan_admin', '');

        if ($action === 'approve') {
            $buku = Buku::findOrFail($pinjam->buku_id);
            if ($buku->stok_buku < 1) {
                return back()->with('error', 'Stok buku habis, tidak dapat menyetujui peminjaman.');
            }

            $pinjam->update([
                'status_approval' => 'approved',
                'tanggal_approval' => now(),
                'approved_by' => Auth::user()->id,
                'catatan_admin' => $catatan,
            ]);

            $buku->decrement('stok_buku');

            // Award points for borrowing
            $gamification = new GamificationController();
            $gamification->awardPoints($pinjam->user, 10, 'borrow', 'Book borrowing approved');

            return back()->with('success', 'Peminjaman buku disetujui.');
        } elseif ($action === 'reject') {
            $pinjam->update([
                'status_approval' => 'rejected',
                'tanggal_approval' => now(),
                'approved_by' => Auth::user()->id,
                'catatan_admin' => $catatan,
            ]);

            return back()->with('success', 'Request peminjaman buku ditolak.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    public function requestKembali(string $id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        // Check if user owns this loan
        if ($pinjam->user_id !== Auth::user()->id) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengembalikan buku ini.');
        }

        // Check if already has pending return request
        if ($pinjam->status === 'request kembali') {
            return back()->with('error', 'Request pengembalian buku sudah dikirim.');
        }

        $pinjam->update([
            'status' => 'request kembali',
            'tanggal_request' => now(),
        ]);

        return back()->with('success', 'Request pengembalian buku berhasil dikirim. Menunggu approval admin.');
    }

    public function approveKembali(string $id, Request $request)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $action = $request->input('action');
        $catatan = $request->input('catatan_admin', '');

        if ($action === 'approve') {
            $buku = Buku::findOrFail($pinjam->buku_id);

            $pinjam->update([
                'status' => 'sudah dikembalikan',
                'tanggal_approval' => now(),
                'approved_by' => Auth::user()->id,
                'catatan_admin' => $catatan,
            ]);

            $buku->increment('stok_buku');

            // Award points for returning book
            $gamification = new GamificationController();
            $gamification->awardPoints($pinjam->user, 5, 'return', 'Book return approved');

            return back()->with('success', 'Pengembalian buku disetujui.');
        } elseif ($action === 'reject') {
            $pinjam->update([
                'status' => 'belum dikembalikan',
                'tanggal_approval' => now(),
                'approved_by' => Auth::user()->id,
                'catatan_admin' => $catatan,
            ]);

            return back()->with('success', 'Request pengembalian buku ditolak.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }
    public function kembalikanbuku(string $id)
    {
       $pinjam=Peminjaman::findorfail($id);
       $buku=Buku::findorfail($pinjam->buku_id);
       $buku->increment('stok_buku');
       $pinjam->delete();
       return back()->with('success', 'Buku berhasil dikembalikan');
    }


}
