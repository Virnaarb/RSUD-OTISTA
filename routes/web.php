<?php

use App\Http\Controllers\ComplaintPdfController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Sipeka\SipekaController;
use Illuminate\Support\Facades\Route;
use App\Models\Department;

// ==================== SIPEKA ROUTES ====================

// Auth
Route::get('/login', [SipekaController::class, 'loginForm'])->name('sipeka.login');
Route::post('/login', [SipekaController::class, 'login'])->name('sipeka.login.post');
Route::post('/logout', [SipekaController::class, 'logout'])->name('sipeka.logout');

// Redirect root
Route::get('/', function () {
    return auth()->check() ? redirect()->route('sipeka.dashboard') : redirect()->route('sipeka.login');
});

// Protected routes
Route::middleware('auth')->group(function () {

    // Period / Tutup Buku
    Route::get('/pilih-periode', [SipekaController::class, 'periodSelect'])->name('sipeka.period.select');
    Route::post('/pilih-periode', [SipekaController::class, 'periodSet'])->name('sipeka.period.set');

    // Dashboard
    Route::get('/dashboard', [SipekaController::class, 'dashboard'])->name('sipeka.dashboard');
    Route::get('/dashboard/cetak', [SipekaController::class, 'dashboardPrint'])->name('sipeka.dashboard.print');

    // Complaints CRUD
    Route::get('/keluhan', [SipekaController::class, 'index'])->name('sipeka.complaints.index');
    Route::get('/keluhan/buat', [SipekaController::class, 'create'])->name('sipeka.complaints.create');
    Route::post('/keluhan', [SipekaController::class, 'store'])->name('sipeka.complaints.store');
    Route::get('/keluhan/{complaint}', [SipekaController::class, 'show'])->name('sipeka.complaints.show');
    Route::get('/keluhan/{complaint}/edit', [SipekaController::class, 'edit'])->name('sipeka.complaints.edit');
    Route::put('/keluhan/{complaint}', [SipekaController::class, 'update'])->name('sipeka.complaints.update');
    Route::put('/keluhan/{complaint}/full', [SipekaController::class, 'updateFull'])->name('sipeka.complaints.update.full');
    Route::post('/keluhan/{complaint}/tanggapan', [SipekaController::class, 'respond'])->name('sipeka.complaints.respond');
    Route::patch('/keluhan/{complaint}/status', [SipekaController::class, 'quickStatus'])->name('sipeka.complaints.quickstatus');

    // Panduan
    Route::get('/panduan', [SipekaController::class, 'manual'])->name('sipeka.manual');

    // Tindak Lanjut (keluhan diteruskan tapi belum ditanggapi)
    Route::get('/tindak-lanjut', [SipekaController::class, 'followupIndex'])->name('sipeka.followup.index');

    // Export PDF individual
    Route::get('/complaints/{complaint}/pdf', [ComplaintPdfController::class, 'download'])->name('complaint.pdf');
    Route::get('/complaints/{complaint}/followup-pdf', [ComplaintPdfController::class, 'downloadFollowup'])->name('complaint.followup.pdf');

    // Laporan Terpadu (harus SEBELUM route laporan lama)
    Route::get('/laporan', [ReportController::class, 'unifiedIndex'])->name('sipeka.reports.index');
    Route::get('/laporan/export-pdf', [ReportController::class, 'exportUnifiedPdf'])->name('sipeka.reports.export.pdf');
    Route::get('/laporan/export-excel', [ReportController::class, 'exportUnifiedExcel'])->name('sipeka.reports.export.excel');

    // Halaman Laporan lama (tetap dipertahankan)
    Route::get('/laporan/bulanan', [ReportController::class, 'monthlyPage'])->name('reports.monthly');
    Route::get('/laporan/bulanan/export', [ReportController::class, 'exportMonthlyPdf'])->name('reports.monthly.export');
    Route::get('/laporan/departemen/{department}', [ReportController::class, 'departmentPage'])->name('reports.department');
    Route::get('/laporan/departemen/{department}/export', [ReportController::class, 'exportDepartmentPdf'])->name('reports.department.export');
});
