<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\BookReservationController;
use App\Http\Controllers\BookReviewController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/show', [DashboardController::class, 'show'])->name('dashboard.show');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/edit', [DashboardController::class, 'update'])->name('dashboard.update');

    Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/katalog/{book:slug}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::post('/katalog/{book:slug}/review', [CatalogController::class, 'storeReview'])->name('catalog.review');

    Route::middleware('role:Anggota')->group(function () {
        Route::get('/peminjaman-saya', [MemberPortalController::class, 'borrowings'])->name('member.borrowings.index');
        Route::get('/denda-saya', [MemberPortalController::class, 'fines'])->name('member.fines.index');
        Route::get('/reservasi-saya', [MemberPortalController::class, 'reservations'])->name('member.reservations.index');
        Route::post('/reservasi-saya', [MemberPortalController::class, 'storeReservation'])->name('member.reservations.store');
        Route::patch('/reservasi-saya/{reservation}/cancel', [MemberPortalController::class, 'cancelReservation'])->name('member.reservations.cancel');
    });

    Route::middleware('role:Admin,Anggota')->group(function () {
        Route::get('/borrowings/{borrowing}/receipt', [BorrowingController::class, 'receipt'])->name('borrowings.receipt');
        Route::get('/fines/{fine}/receipt', [FineController::class, 'receipt'])->name('fines.receipt');
    });

    Route::middleware('role:Admin')->group(function () {
        Route::resource('/user', UserController::class);
        Route::resource('/members', MemberController::class);
        Route::resource('/categories', CategoryController::class);
        Route::resource('/authors', AuthorController::class);
        Route::resource('/publishers', PublisherController::class);
        Route::resource('/books', BookController::class);
        Route::resource('/book-copies', BookCopyController::class);
        Route::resource('/borrowings', BorrowingController::class);
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::post('/borrowings/{borrowing}/extend', [BorrowingController::class, 'extend'])->name('borrowings.extend');
        Route::resource('/fines', FineController::class);
        Route::post('/fines/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');
        Route::post('/fines/{fine}/waive', [FineController::class, 'waive'])->name('fines.waive');
        Route::resource('/reservations', BookReservationController::class);
        Route::post('/reservations/{reservation}/ready', [BookReservationController::class, 'ready'])->name('reservations.ready');
        Route::post('/reservations/{reservation}/fulfill', [BookReservationController::class, 'fulfill'])->name('reservations.fulfill');
        Route::post('/reservations/{reservation}/cancel', [BookReservationController::class, 'cancel'])->name('reservations.cancel');
        Route::resource('/reviews', BookReviewController::class)->only(['index', 'update', 'destroy']);
        Route::get('/reports', [ReportController::class, 'inventory'])->name('reports.index');
        Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('/reports/circulations', [ReportController::class, 'circulations'])->name('reports.circulations');
        Route::get('/reports/fines', [ReportController::class, 'fines'])->name('reports.fines');
        Route::get('/reports/popular', [ReportController::class, 'popular'])->name('reports.popular');
        Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
        Route::put('/setting', [SettingController::class, 'update'])->name('setting.update');
    });

    Route::post('/switch-user', [AuthController::class, 'switchUser'])->name('switch-user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
