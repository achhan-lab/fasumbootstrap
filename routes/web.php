<?php

use App\Http\Controllers\Auth\OtentifikasiPelaporController;
use App\Http\Controllers\Auth\OtentifikasiAdminController;
use App\Http\Controllers\Admin\LaporanAdminController;
use App\Http\Controllers\LaporanPelaporController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\ProfilPelaporController;
use App\Http\Controllers\DashboardPelaporController;
use App\Http\Controllers\Admin\PenggunaAdminController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Models\Pengguna;
use App\Models\KategoriFasum;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// ============ PUBLIC ROUTES ============
Route::get('/', function () {
    return view('welcome');
});

// ============ SIMPLE HTML LIST ROUTES ============
Route::get('/listUser', function () {
    $pengguna = Pengguna::all();
    return view('list_user', ['pengguna' => $pengguna]);
})->name('list.user');

Route::get('/listKategori', function () {
    $kategori = KategoriFasum::all();
    return view('list_kategori', ['kategori' => $kategori]);
})->name('list.kategori');

// ============ CRUD USER ============
Route::get('/user/create', function () {
    return view('user_form', ['user' => null]);
})->name('user.create');

Route::post('/user/store', function (Request $request) {
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:pengguna,username',
        'password' => 'required|min:6',
        'role' => 'required',
    ]);
    Pengguna::create([
        'nama' => $request->nama,
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'kontak' => $request->kontak,
    ]);
    return redirect()->route('list.user');
})->name('user.store');

Route::get('/user/{id}/edit', function ($id) {
    $user = Pengguna::findOrFail($id);
    return view('user_form', ['user' => $user]);
})->name('user.edit');

Route::post('/user/{id}/update', function (Request $request, $id) {
    $user = Pengguna::findOrFail($id);
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:pengguna,username,' . $id,
        'role' => 'required',
    ]);
    $data = [
        'nama' => $request->nama,
        'username' => $request->username,
        'role' => $request->role,
        'kontak' => $request->kontak,
    ];
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }
    $user->update($data);
    return redirect()->route('list.user');
})->name('user.update');

Route::post('/user/{id}/delete', function ($id) {
    Pengguna::findOrFail($id)->delete();
    return redirect()->route('list.user');
})->name('user.delete');

// ============ CRUD KATEGORI ============
Route::get('/kategori/create', function () {
    return view('kategori_form', ['kategori' => null]);
})->name('kategori.create');

Route::post('/kategori/store', function (Request $request) {
    $request->validate([
        'nama' => 'required',
    ]);
    KategoriFasum::create([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
    ]);
    return redirect()->route('list.kategori');
})->name('kategori.store');

Route::get('/kategori/{id}/edit', function ($id) {
    $kategori = KategoriFasum::findOrFail($id);
    return view('kategori_form', ['kategori' => $kategori]);
})->name('kategori.edit');

Route::post('/kategori/{id}/update', function (Request $request, $id) {
    $kategori = KategoriFasum::findOrFail($id);
    $request->validate(['nama' => 'required']);
    $kategori->update([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
    ]);
    return redirect()->route('list.kategori');
})->name('kategori.update');

Route::post('/kategori/{id}/delete', function ($id) {
    KategoriFasum::findOrFail($id)->delete();
    return redirect()->route('list.kategori');
})->name('kategori.delete');


// ============ PELAPOR AUTHENTICATION ============
Route::prefix('pelapor')->group(function () {
    Route::get('/register', [OtentifikasiPelaporController::class, 'showLogin'])->middleware('guest:pelapor')->name('pelapor.register.show');
    Route::post('/register', [OtentifikasiPelaporController::class, 'register'])->middleware('guest:pelapor', 'throttle:5,1')->name('pelapor.register');
    Route::get('/login', [OtentifikasiPelaporController::class, 'showLogin'])->middleware('guest:pelapor')->name('pelapor.login.show');
    Route::post('/login', [OtentifikasiPelaporController::class, 'login'])->middleware('guest:pelapor', 'throttle:5,1')->name('pelapor.login');
    Route::post('/logout', [OtentifikasiPelaporController::class, 'logout'])->middleware('auth:pelapor')->name('pelapor.logout');
});

// ============ ADMIN AUTHENTICATION ============
Route::prefix('admin/auth')->group(function () {
    Route::get('/login', [OtentifikasiAdminController::class, 'showLogin'])->middleware('guest:admin')->name('admin.login.show');
    Route::post('/login', [OtentifikasiAdminController::class, 'login'])->middleware('guest:admin', 'throttle:5,1')->name('admin.login');
    Route::post('/logout', [OtentifikasiAdminController::class, 'logout'])->middleware('auth:admin')->name('admin.logout');
});

// ============ ADMIN ROUTES ============
Route::middleware('auth:admin', 'admin.role')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [LaporanAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [LaporanAdminController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/maps', [LaporanAdminController::class, 'maps'])->name('laporan.maps');
    Route::get('/charts', [LaporanAdminController::class, 'charts'])->name('charts');
    Route::get('/laporan/{laporan}', [LaporanAdminController::class, 'show'])->name('laporan.show');
    Route::put('/laporan/{laporan}', [LaporanAdminController::class, 'update'])->name('laporan.update');
    Route::post('/laporan/{laporan}/komentar', [KomentarController::class, 'store'])->name('laporan.komentar.store');
    Route::get('/settings', [PengaturanController::class, 'index'])->name('settings');
    Route::post('/settings/backup', [PengaturanController::class, 'backup'])->name('settings.backup');
    Route::get('/profile', [OtentifikasiAdminController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [OtentifikasiAdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/users', [PenggunaAdminController::class, 'index'])->name('users.index');
    Route::get('/users/create', [PenggunaAdminController::class, 'create'])->name('users.create');
    Route::post('/users', [PenggunaAdminController::class, 'store'])->name('users.store');
    Route::delete('/users/{id}', [PenggunaAdminController::class, 'destroy'])->name('users.destroy');
});

// ============ PELAPOR AUTHENTICATED ROUTES ============
Route::middleware('auth:pelapor')->group(function () {
    Route::get('/home', [DashboardPelaporController::class, 'index'])->name('home');

    Route::prefix('lapor')->group(function () {
        Route::get('/create', [LaporanPelaporController::class, 'create'])->name('lapor.create');
        Route::post('/store', [LaporanPelaporController::class, 'store'])->name('lapor.store');
        Route::get('/maps', [LaporanPelaporController::class, 'maps'])->name('lapor.maps');
        Route::get('/{laporan}', [LaporanPelaporController::class, 'show'])->name('lapor.show');
        Route::post('/{laporan}/komentar', [KomentarController::class, 'store'])->name('lapor.komentar.store');
        Route::post('/{laporan}/foto', [LaporanPelaporController::class, 'uploadFoto'])->name('lapor.foto.upload');
        Route::delete('/{laporan}/foto/{foto}', [LaporanPelaporController::class, 'deleteFoto'])->name('lapor.foto.delete');
        Route::delete('/{laporan}', [LaporanPelaporController::class, 'destroy'])->name('lapor.destroy');
    });

    Route::get('/pelapor/profile/edit', [ProfilPelaporController::class, 'edit'])->name('pelapor.profile.edit');
    Route::put('/pelapor/profile', [ProfilPelaporController::class, 'update'])->name('pelapor.profile.update');
});
