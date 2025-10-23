<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ShowUserController extends Controller
{
    public function menampilkanadmin_admin(){
         if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'admin');
        return view('dashboard.admin.kelolaadmin', compact('users'));
    }
    public function menampilkanguru_admin(){
         if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'guru');
        return view('dashboard.admin.kelolaguru', compact('users'));
    }
    public function menampilkansiswa_admin(){
         if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'siswa');
        return view('dashboard.admin.kelolasiswa', compact('users'));
    }

    public function menampilkanadmin_guru(){
         if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'admin');
        return view('dashboard.guru.kelolaadmin', compact('users'));
    }
    public function menampilkanguru_guru(){
         if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'guru');
        return view('dashboard.guru.kelolaguru', compact('users'));
    }
    public function menampilkansiswa_guru(){
         if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'siswa');
        return view('dashboard.guru.kelolasiswa', compact('users'));
    }

    public function menampilkanadmin_siswa(){
         if(Auth::user()->role!='siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'admin');
        return view('dashboard.siswa.kelolaadmin', compact('users'));
    }
    public function menampilkanguru_siswa(){
         if(Auth::user()->role!='siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'guru');
        return view('dashboard.siswa.kelolaguru', compact('users'));
    }
    public function menampilkansiswa_siswa(){
         if(Auth::user()->role!='siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $users=User::all()->where('role', 'siswa');
        return view('dashboard.siswa.kelolasiswa', compact('users'));
    }



    public function adduser(){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return view('dashboard.admin.adduser');
    }
    public function tambahuser(Request $request):RedirectResponse{
        $request->validate([
            'nama_lengkap' => ['required', 'max:255'],
            'email' => ['required', 'email:dns', 'unique:users,email'],
            'telephone' => ['required', 'max:15'],
            'password' => ['required', 'min:6'],
            'role' => ['required'],
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'kelas' => $request->kelas,
        ]);

        return redirect('/dashboard/admin/kelolauser')->with('success', 'User berhasil ditambahkan');
    }
    public function hapususer(string $id){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $user=User::find($id);
        $user->delete();
        return redirect('/dashboard/admin/kelolauser')->with('success', 'User berhasil dihapus');
    }
    public function edituser(string $id){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        $user=User::find($id);
        return view('dashboard.admin.edituser', compact('user'));
    }
    public function updateuser(Request $request, string $id):RedirectResponse{
        $request->validate([
            'nama_lengkap' => ['required', 'max:255'],
            'email' => ['required', 'email:dns'],
            'telephone' => ['required', 'max:15'],
            'role' => ['required'],
        ]); 
        $user=User::find($id);
        $user->nama_lengkap = $request->nama_lengkap;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        if($request->password){     
            $request->validate([
                'password' => ['min:6'],
            ]);
            $user->password = bcrypt($request->password);
        }
        $user->role = $request->role;
        $user->kelas = $request->kelas;
        $user->save();
        return redirect('/dashboard/admin/kelolauser')->with('success', 'User berhasil diupdate');
    }
}
