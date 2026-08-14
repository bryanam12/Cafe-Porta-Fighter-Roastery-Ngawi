<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

    // Route::middleware('auth')->group(function () {
    // Tampilkan form ubah password
    // Route::get('change-password', function () {
    //     return view('auth.change-password');
    // })->name('password.change');

    // Proses update password
    // Route::post('change-password', function (Request $request) {
    //     $request->validate([
    //         'current_password'      => 'required',
    //         'password'              => 'required|min:8|confirmed',
    //     ]);

        // Cek kecocokan password lama
    //     if (! Hash::check($request->current_password, $request->user()->password)) {
    //         return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
    //     }

    //     // Simpan password baru
    //     $request->user()->update([
    //         'password' => Hash::make($request->password),
    //     ]);

    //     return back()->with('status', 'Password berhasil diubah!');
    // })->name('password.update');
// });

Route::middleware('guest')->group(function () {
    Route::get('change-password', function () {
        return view('auth.change-password-guest');
    })->name('password.change');

    Route::post('change-password', function (Request $req) {
        $req->validate([
            'email'             => 'required|email|exists:users,email',
            'current_password'  => 'required',
            'password'          => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $req->email)->first();

        if (! Hash::check($req->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.'
            ]);
        }

        $user->update(['password' => Hash::make($req->password)]);

        return redirect()->route('login')
                         ->with('status', 'Password berhasil diubah.');
    })->name('password.change.store');
});


// Route Lupa Password (Harus di luar grup 'auth')
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');

// Grup Route yang hanya bisa diakses oleh user yang login
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Transaksi
    Route::prefix('transaksi')->group(function () {
        Route::resource('pengeluaran', PengeluaranController::class);
        Route::resource('stok', StokController::class);
    });

    // Pesanan
    Route::prefix('pesanan')->group(function () {
        Route::resource('pesanan', PesananController::class);
        Route::get('/pesanan/{id}/struk', [PesananController::class, 'struk'])->name('pesanan.struk');
        Route::get('/{id}/detail', [PesananController::class, 'detail'])->name('pesanan.detail');
    });

    // Laporan
    Route::prefix('laporan')->group(function () {
        Route::get('/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
        Route::get('/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
        Route::get('/pembayaran', [LaporanController::class, 'pembayaran'])->name('laporan.pembayaran');
        Route::get('/pembayaran/cetak', [LaporanController::class, 'cetakPembayaran'])->name('laporan.pembayaran.cetak');
        Route::get('/pengeluaran', [PengeluaranController::class, 'laporanPengeluaran'])->name('laporan.pengeluaran');
        Route::get('/pengeluaran/pdf', [PengeluaranController::class, 'laporanPengeluaranPDF'])->name('laporan.pengeluaran.pdf');
        Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/pemesanan', [PesananController::class, 'laporanPemesanan'])->name('laporan.pemesanan');
        Route::get('/pemesanan/pdf', [PesananController::class, 'generatePDF'])->name('laporan.pemesanan.pdf');
    });

    // Supplier
    Route::prefix('supplier')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('supplier.index');
        Route::get('/create', [SupplierController::class, 'create'])->name('supplier.create');
        Route::post('/', [SupplierController::class, 'store'])->name('supplier.store');
        Route::get('/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
        Route::put('/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    });

    // Produk dan Kategori
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class)->except(['show']);

    // Admin Only
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::resource('users', UserController::class)->except(['index', 'show']);
    });

    // Kasir Only
    Route::middleware(['role:kasir'])->group(function () {
        // Route khusus kasir
    });
});

// Auth default routes (login, register, etc.)
require __DIR__.'/auth.php';
