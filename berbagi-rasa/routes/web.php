<?php

use App\Http\Controllers\AdminBusinessController;
use App\Http\Controllers\AdminFeedbackController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UmkmClaimController;
use App\Http\Controllers\UmkmFoodController;
use App\Http\Controllers\UmkmReportController;
use App\Http\Controllers\UserFoodController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.home');
        }

        if (session('mode') === 'umkm' && $user->business()->exists()) {
            return redirect()->route('umkm.home');
        }

        return redirect()->route('user.home');
    })->name('dashboard');

    Route::middleware('role:user,umkm')->group(function () {
        Route::post('/ganti-mode', [BusinessController::class, 'switchMode'])->name('mode.switch');
        Route::get('/usaha', [BusinessController::class, 'edit'])->name('business.edit');
        Route::post('/usaha', [BusinessController::class, 'update'])->name('business.update');
        Route::get('/saya', [MeController::class, 'show'])->name('me.show');
        Route::get('/saya/edit', [MeController::class, 'edit'])->name('me.edit');
        Route::post('/saya/edit', [MeController::class, 'update'])->name('me.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/masukan', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/masukan', [FeedbackController::class, 'store'])->name('feedback.store');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.home', [
                'pending' => \App\Models\Business::where('verification_status', 'pending')->count(),
                'verified' => \App\Models\Business::where('verification_status', 'verified')->count(),
                'newFeedback' => \App\Models\Feedback::where('status', 'new')->count(),
                'saved' => \App\Models\Claim::where('status', 'picked_up')->count(),
            ]);
        })->name('home');
        Route::get('/usaha', [AdminBusinessController::class, 'index'])->name('businesses.index');
        Route::patch('/usaha/{business}/status', [AdminBusinessController::class, 'updateStatus'])->name('businesses.status');
        Route::get('/masukan', [AdminFeedbackController::class, 'index'])->name('feedback.index');
        Route::get('/masukan/cetak', [AdminFeedbackController::class, 'print'])->name('feedback.print');
        Route::patch('/masukan/{feedback}/status', [AdminFeedbackController::class, 'updateStatus'])->name('feedback.status');
    });

    Route::middleware('mode:umkm')->prefix('umkm')->name('umkm.')->group(function () {
        Route::view('/', 'umkm.home')->name('home');
        Route::get('/posting', [UmkmFoodController::class, 'index'])->name('foods.index');
        Route::get('/posting/baru', [UmkmFoodController::class, 'create'])->name('foods.create');
        Route::post('/posting', [UmkmFoodController::class, 'store'])->name('foods.store');
        Route::get('/klaim', [UmkmClaimController::class, 'index'])->name('claims.index');
        Route::patch('/klaim/{claim}/diambil', [UmkmClaimController::class, 'pickup'])->name('claims.pickup');
        Route::patch('/klaim/{claim}/tidak-datang', [UmkmClaimController::class, 'noShow'])->name('claims.noshow');
        Route::get('/laporan', [UmkmReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [UmkmReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/laporan/excel', [UmkmReportController::class, 'excel'])->name('reports.excel');
        Route::patch('/posting/{food}/tutup', [UmkmFoodController::class, 'close'])->name('foods.close');
    });

    Route::middleware('role:user,umkm')->prefix('beranda')->name('user.')->group(function () {
        Route::get('/', [UserFoodController::class, 'index'])->name('home');
        Route::get('/warung/{business}', [UserFoodController::class, 'showBusiness'])->name('business.show');
        Route::get('/peta', [UserFoodController::class, 'map'])->name('map');
        Route::get('/klaim-saya', [ClaimController::class, 'index'])->name('claims.index');
        Route::post('/klaim/{food}', [ClaimController::class, 'store'])->name('claims.store');
        Route::get('/ulasan/{claim}', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/ulasan/{claim}', [ReviewController::class, 'store'])->name('reviews.store');
        Route::patch('/klaim/{claim}/batal', [ClaimController::class, 'cancel'])->name('claims.cancel');
    });
});

require __DIR__.'/auth.php';
