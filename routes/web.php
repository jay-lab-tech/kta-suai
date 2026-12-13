<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\UserPortalController;

// ================= AUTENTIKASI =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/admin', [AuthController::class, 'login'])->name('login.action');
Route::post('/login/member', [AuthController::class, 'loginMember'])->name('login.member');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= PORTAL PEGAWAI / KARYAWAN (Read-Only) =================
Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('/dashboard', [UserPortalController::class, 'dashboard'])->name('dashboard'); // <-- Rute Baru
    Route::get('/card', [UserPortalController::class, 'myCard'])->name('card');
    Route::get('/organization', [UserPortalController::class, 'organization'])->name('organization');
    Route::get('/finance', [UserPortalController::class, 'finance'])->name('finance');
    Route::get('/activity', [UserPortalController::class, 'activity'])->name('activity');
    Route::get('/activity/{id}', [UserPortalController::class, 'showArticle'])->name('activity.show'); // <-- Tambahkan ini
Route::get('/card/export-pdf', [UserPortalController::class, 'exportPdfCard'])->name('card.export');});
Route::get('/my-card', fn() => redirect()->route('portal.card'))->name('member.my_card');

// ================= ADMIN PENGURUS (Full Akses) =================
Route::middleware(['auth'])->group(function () {
    // 1. Dashboard Ringkasan Utama (Setelah login langsung ke sini)
    Route::get('/', [MemberController::class, 'dashboard'])->name('admin.dashboard');

    // 2. Modul Data Anggota KTA (Lengkap dengan CRUD & Batch Print)
    Route::get('/members', [MemberController::class, 'index'])->name('member.index');
    Route::get('/member/create', [MemberController::class, 'create'])->name('member.create');
    Route::post('/member/store', [MemberController::class, 'store'])->name('member.store');
    Route::get('/member/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
    Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
    Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
    Route::get('/member/{id}/card', [MemberController::class, 'showCard'])->name('member.card');
    Route::post('/members/print-batch', [MemberController::class, 'printBatch'])->name('member.print_batch');

    // 3. Modul Struktur Organisasi
    Route::get('/admin/organization', [OrganizationController::class, 'index'])->name('admin.organization.index');
    Route::post('/admin/organization', [OrganizationController::class, 'store'])->name('admin.organization.store');
    Route::delete('/admin/organization/{id}', [OrganizationController::class, 'destroy'])->name('admin.organization.destroy');
    Route::get('/admin/organization/{id}/edit', [OrganizationController::class, 'edit'])->name('admin.organization.edit');
Route::put('/admin/organization/{id}', [OrganizationController::class, 'update'])->name('admin.organization.update');

    // 4. Modul Laporan Keuangan & Cetak Laporan
    Route::get('/admin/finance', [FinanceController::class, 'index'])->name('admin.finance.index');
    Route::get('/admin/finance/print', [FinanceController::class, 'printReport'])->name('admin.finance.print');
    Route::post('/admin/finance', [FinanceController::class, 'store'])->name('admin.finance.store');
    Route::delete('/admin/finance/{id}', [FinanceController::class, 'destroy'])->name('admin.finance.destroy');
    Route::get('/admin/finance/print', [FinanceController::class, 'printReport'])->name('admin.finance.print');
Route::get('/admin/finance/export-pdf', [FinanceController::class, 'exportPdf'])->name('admin.finance.export_pdf');

    // 5. Modul Kegiatan PUK
    Route::get('/admin/activity', [ActivityController::class, 'index'])->name('admin.activity.index');
    Route::post('/admin/activity', [ActivityController::class, 'store'])->name('admin.activity.store');
    Route::delete('/admin/activity/{id}', [ActivityController::class, 'destroy'])->name('admin.activity.destroy');
    Route::put('/admin/activity/{id}', [ActivityController::class, 'update'])->name('admin.activity.update');
});