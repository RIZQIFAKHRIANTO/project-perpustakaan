<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class BukuController extends Controller
{
    public function kelolabukuadmin(){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $bukus = Buku::latest()->get();
        return view('dashboard.admin/kelolabuku', compact('bukus'));
    }
    public function kelolabukuguru(){
         if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $bukus=Buku::latest()->paginate(4);
        return view('dashboard.guru/kelolabuku', compact('bukus'));
    }
    public function kelolabukusiswa(){
         if(Auth::user()->role != 'siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $bukus=Buku::latest()->paginate(4);
        return view('dashboard.siswa/kelolabuku', compact('bukus'));
    }

    public function tambahbuku(Request $request):RedirectResponse{
        $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'jenis_buku' => ['required'],
            'stok_buku' => ['required'],
            'kondisi_buku' => ['required'],
            'gambar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $gambar=$request->file('gambar');
        $imagePath = $gambar->store('gambar', 'public');

        Buku::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'jenis_buku' => $request->jenis_buku,
            'stok_buku' => $request->stok_buku,
            'kondisi_buku' => $request->kondisi_buku,
            'gambar' => $imagePath,
        ]);

        return redirect('/dashboard/admin/kelolabuku')->with('success', 'Buku berhasil ditambahkan');

    }

    public function editbuku(string $id){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $buku=Buku::find($id);
        return view('dashboard.admin.editbuku', compact('buku'));
    }
    public function updatebuku(Request $request, string $id):RedirectResponse{
        $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'jenis_buku' => ['required'],
            'stok_buku' => ['required'],
            'kondisi_buku' => ['required'],
            'gambar' => ['image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $buku=Buku::find($id);

        if($request->hasFile('gambar')){
            $gambar=$request->file('gambar');
            $imagePath = $gambar->store('gambar', 'public');
            $buku->gambar = $imagePath;
        }

        $buku->judul = $request->judul;
        $buku->deskripsi = $request->deskripsi;
        $buku->jenis_buku = $request->jenis_buku;
        $buku->stok_buku = $request->stok_buku;
        $buku->kondisi_buku = $request->kondisi_buku;
        $buku->save();

        return redirect('/dashboard/admin/kelolabuku')->with('success', 'Buku berhasil diupdate');
    }
    public function hapusbuku($id):RedirectResponse{
        $buku=Buku::find($id);
        $buku->delete();
        return redirect('/dashboard/admin/kelolabuku')->with('success', 'Buku berhasil dihapus');
    }
}
