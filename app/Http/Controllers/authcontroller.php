<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class authcontroller extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => ['required', 'email:dns',],
            'password' => ['required', 'min:6']

        ]);
        if(Auth::attempt(['email'=>$request->email, 'password'=>$request->password])){
                $user=Auth::user();
                $role=$user->role;
                if($role==='admin'){
                    return redirect('/dashboard/admin');
                }
                if($role==='guru'){
                    return redirect('/dashboard/guru');
                }
                if($role==='siswa'){
                    return redirect('/dashboard/siswa');
                }
        }
            return redirect('/login')->with('error', 'Email atau password salah');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboardAdmin(){
        if(Auth::user()->role !== 'admin'){

        }
        $totalUsers = \App\Models\User::count();
        $totalBuku = \App\Models\Buku::count();
        $peminjamanAktif = \App\Models\Peminjaman::where('status', 'belum dikembalikan')->count();

        // Top 5 buku yang sedang dipinjam oleh guru dan siswa
        $topBooks = \App\Models\Peminjaman::selectRaw('buku_id, COUNT(*) as count')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->whereIn('users.role', ['guru', 'siswa'])
            ->where('peminjaman.status', 'belum dikembalikan')
            ->groupBy('buku_id')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->with('buku')
            ->get()
            ->map(function($item) {
                return [
                    'judul' => $item->buku->judul ?? 'Unknown',
                    'count' => $item->count
                ];
            });

        $bookTitles = $topBooks->pluck('judul');
        $bookCounts = $topBooks->pluck('count');

        // Data untuk pie chart distribusi siswa per kelas
        $classDistribution = \App\Models\User::selectRaw('kelas, COUNT(*) as count')
            ->where('role', 'siswa')
            ->whereNotNull('kelas')
            ->groupBy('kelas')
            ->orderBy('count', 'desc')
            ->get();

        $classLabels = $classDistribution->pluck('kelas');
        $classCounts = $classDistribution->pluck('count');

        return view('dashboard.admin.dashboardadmin', compact('totalUsers', 'totalBuku', 'peminjamanAktif', 'bookTitles', 'bookCounts', 'topBooks', 'classLabels', 'classCounts'));
    }
    public function dashboardGuru(){
        if(Auth::user()->role !== 'guru'){
            return redirect('/dashboard/'.Auth::user()->role);
        }
        $totalUsers = \App\Models\User::whereIn('role', ['guru', 'siswa'])->count();
        $totalBuku = \App\Models\Buku::count();
        $peminjamanAktif = \App\Models\Peminjaman::where('status', 'dipinjam')->count();

        // Top 5 buku dengan rating tertinggi yang telah dipinjam oleh guru dan siswa
        $topRatedBooks = \App\Models\Peminjaman::selectRaw('buku_id, AVG(rating) as avg_rating, COUNT(*) as total_ratings')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->whereIn('users.role', ['guru', 'siswa'])
            ->whereNotNull('rating')
            ->groupBy('buku_id')
            ->orderBy('avg_rating', 'desc')
            ->limit(5)
            ->with('buku')
            ->get()
            ->map(function($item) {
                return [
                    'judul' => $item->buku->judul ?? 'Unknown',
                    'avg_rating' => round($item->avg_rating, 1),
                    'total_ratings' => $item->total_ratings
                ];
            });

        return view('dashboard.guru.dashboardguru', compact('totalUsers', 'totalBuku', 'peminjamanAktif', 'topRatedBooks'));
    }

    public function dashboardSiswa(){
        if(Auth::user()->role !== 'siswa'){
            return redirect('/dashboard/'.Auth::user()->role);
        }
        $totalBuku = \App\Models\Buku::count();
        $peminjamanAktif = \App\Models\Peminjaman::where('user_id', Auth::id())->where('status', 'dipinjam')->count();
        $totalUsers = 1; // For siswa, maybe show their own "user" count or something, but keeping simple

        // Top 5 buku dengan rating tertinggi yang telah dipinjam oleh guru dan siswa
        $topRatedBooks = \App\Models\Peminjaman::selectRaw('buku_id, AVG(rating) as avg_rating, COUNT(*) as total_ratings')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->whereIn('users.role', ['guru', 'siswa'])
            ->whereNotNull('rating')
            ->groupBy('buku_id')
            ->orderBy('avg_rating', 'desc')
            ->limit(5)
            ->with('buku')
            ->get()
            ->map(function($item) {
                return [
                    'judul' => $item->buku->judul ?? 'Unknown',
                    'avg_rating' => round($item->avg_rating, 1),
                    'total_ratings' => $item->total_ratings
                ];
            });

        return view('dashboard.siswa.dashboardmurid', compact('totalUsers', 'totalBuku', 'peminjamanAktif', 'topRatedBooks'));
    }
}
