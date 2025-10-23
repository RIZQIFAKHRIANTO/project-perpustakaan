<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShowUserController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
});
Route::post('/login', [App\Http\Controllers\authcontroller::class, 'login'])->name('login');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', [App\Http\Controllers\authcontroller::class, 'dashboardAdmin']);
    Route::get('/dashboard/guru', [App\Http\Controllers\authcontroller::class, 'dashboardGuru']);
    Route::get('/dashboard/siswa', [App\Http\Controllers\authcontroller::class, 'dashboardSiswa']);

    Route::get('/dashboard/admin/kelolauser', function(){
        if(Auth::user()->role != 'admin'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return view('dashboard.admin.kelolauserpilih');
    });
    Route::get('/dashboard/guru/kelolauser', function(){
        if(Auth::user()->role != 'guru'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return view('dashboard.guru.kelolauserpilih');
    });
    Route::get('/dashboard/siswa/kelolauser', function(){
        if(Auth::user()->role != 'siswa'){
            return back()->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return view('dashboard.siswa.kelolauserpilih');
    });

    Route::get('/dashboard/admin/kelolabuku', [App\Http\Controllers\BukuController::class, 'kelolabukuadmin']);
    Route::get('/dashboard/guru/kelolabuku', [App\Http\Controllers\BukuController::class, 'kelolabukuguru']);
    Route::get('/dashboard/siswa/kelolabuku', [App\Http\Controllers\BukuController::class, 'kelolabukusiswa']);

    Route::get('/dashboard/admin/logpeminjaman', [App\Http\Controllers\PeminjamanController::class, 'logpinjamadmin']);
    Route::get('/dashboard/guru/logpeminjaman', [App\Http\Controllers\PeminjamanController::class, 'logpinjamguru']);
    Route::get('/dashboard/siswa/logpeminjaman', [App\Http\Controllers\PeminjamanController::class, 'logpinjamsiswa']);
    Route::get('/dashboard/admin/ratingbuku', [App\Http\Controllers\RatingController::class, 'index']);
    Route::get('/dashboard/admin/reservations', [App\Http\Controllers\ReservationController::class, 'index']);
    Route::post('/reservations', [App\Http\Controllers\ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{id}', [App\Http\Controllers\ReservationController::class, 'show']);
    Route::put('/reservations/{reservation}', [App\Http\Controllers\ReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/reservations/{reservation}', [App\Http\Controllers\ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::post('/reservations/{reservation}/cancel', [App\Http\Controllers\ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::get('/api/books/{bukuId}/availability', [App\Http\Controllers\ReservationController::class, 'checkAvailability']);

    Route::get('/dashboard/admin/kelolaadmin', [App\Http\Controllers\ShowUserController::class, 'menampilkanadmin_admin']);
    Route::get('/dashboard/admin/kelolaguru', [App\Http\Controllers\ShowUserController::class, 'menampilkanguru_admin']);
    Route::get('/dashboard/admin/kelolasiswa', [App\Http\Controllers\ShowUserController::class, 'menampilkansiswa_admin']);

    Route::get('/dashboard/guru/kelolaadmin', [App\Http\Controllers\ShowUserController::class, 'menampilkanadmin_guru']);
    Route::get('/dashboard/guru/kelolaguru', [App\Http\Controllers\ShowUserController::class, 'menampilkanguru_guru']);
    Route::get('/dashboard/guru/kelolasiswa', [App\Http\Controllers\ShowUserController::class, 'menampilkansiswa_guru']);

    Route::get('/dashboard/siswa/kelolaadmin', [App\Http\Controllers\ShowUserController::class, 'menampilkanadmin_siswa']);
    Route::get('/dashboard/siswa/kelolaguru', [App\Http\Controllers\ShowUserController::class, 'menampilkanguru_siswa']);
    Route::get('/dashboard/siswa/kelolasiswa', [App\Http\Controllers\ShowUserController::class, 'menampilkansiswa_siswa']);

    Route::get('/dashboard/admin/adduser', [App\Http\Controllers\ShowUserController::class, 'adduser']);
    Route::post('/dashboard/admin/tambahuser', [App\Http\Controllers\ShowUserController::class, 'tambahuser'])->name('tambahuser');
    Route::get('/dashboard/admin/hapususer/{id}', [App\Http\Controllers\ShowUserController::class, 'hapususer']);
    Route::get('/dashboard/admin/edituser/{id}', [App\Http\Controllers\ShowUserController::class, 'edituser']);
    Route::post('/dashboard/admin/updateuser/{id}', [App\Http\Controllers\ShowUserController::class, 'updateuser'])->name('updateuser');

    Route::get('/dashboard/admin/addbuku', function(){
        return view('dashboard.admin.addbuku');
    });
    Route::post('/dashboard/admin/tambahbuku', [App\Http\Controllers\BukuController::class, 'tambahbuku'])->name('tambahbuku');
    Route::get('/dashboard/admin/hapusbuku/{id}', [App\Http\Controllers\BukuController::class, 'hapusbuku']);
    Route::get('/dashboard/admin/editbuku/{id}', [App\Http\Controllers\BukuController::class, 'editbuku']);
    Route::post('/dashboard/admin/updatebuku/{id}', [App\Http\Controllers\BukuController::class, 'updatebuku'])->name('updatebuku');
    Route::post('/dashboard/guru/requestpinjam/{id}', [App\Http\Controllers\PeminjamanController::class, 'requestPinjam'])->name('requestpinjam');
    Route::post('/dashboard/siswa/requestpinjam/{id}', [App\Http\Controllers\PeminjamanController::class, 'requestPinjam'])->name('requestpinjam');
    Route::post('/dashboard/siswa/requestkembali/{id}', [App\Http\Controllers\PeminjamanController::class, 'requestKembali'])->name('requestkembali');
    Route::post('/dashboard/guru/requestkembali/{id}', [App\Http\Controllers\PeminjamanController::class, 'requestKembali'])->name('requestkembali');
    Route::post('/dashboard/admin/approvepinjam/{id}', [App\Http\Controllers\PeminjamanController::class, 'approvePinjam'])->name('approvepinjam');
    Route::post('/dashboard/admin/approvekembali/{id}', [App\Http\Controllers\PeminjamanController::class, 'approveKembali'])->name('approvekembali');
    Route::post('/dashboard/siswa/rate/{id}', [App\Http\Controllers\RatingController::class, 'store'])->name('rate');
    Route::post('/dashboard/guru/rate/{id}', [App\Http\Controllers\RatingController::class, 'store'])->name('rate');

    Route::post('/logout', [App\Http\Controllers\authcontroller::class, 'logout'])->name('logout');
});