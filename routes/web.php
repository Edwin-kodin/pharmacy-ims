<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\ReportExportController;
use App\Models\Drug;

/*
|--------------------------------------------------------------------------
| Public area (demo login using session flag: is_public_logged_in)
|--------------------------------------------------------------------------
*/

Route::get('/',            [PublicController::class, 'showLogin'])->name('public.login');
Route::post('/login',      [PublicController::class, 'login'])->name('authenticate');

Route::get('/dashboard',   [PublicController::class, 'dashboard'])->name('public.dashboard');
Route::post('/logout',     [PublicController::class, 'logout'])->name('public.logout');

// Public pages reachable after demo login
Route::get('/inventory',   [DrugController::class, 'getDrugView'])->name('public.inventory');
Route::get('/inventory/drug/{id}',        [DrugController::class, 'destroycontent'])->name('public.destroy');
Route::get('/reports',   [PublicController::class, 'getReportView']);
Route::view('/settings',   'layouts.settings')->name('public.settings');

/*
|--------------------------------------------------------------------------
| Admin area (real admin auth handled by your AdminController)
|--------------------------------------------------------------------------
*/

Route::get('admin/login',  [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard',  [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/logout',     [AdminController::class, 'logout'])->name('admin.logout');

    Route::get('/users',        [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/store', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{id}',        [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/users/edit/{id}',        [AdminController::class, 'editUserView'])->name('admin.users.edit');
    Route::post('/users/edit/store',        [AdminController::class, 'editUserStore'])->name('admin.users.edit.store');

    Route::get('/inventory',    [AdminController::class, 'inventory'])->name('admin.inventory');
    Route::post('/inventory',    [AdminController::class, 'storeInventory'])->name('admin.inventory.store');
    Route::get('/admin/inventory/{id}',        [AdminController::class, 'destroyInventory'])->name('admin.inventory.destroy');
    Route::get('/sales',        [AdminController::class, 'sales'])->name('admin.sales');
    Route::get('/reports',      [AdminController::class, 'reports'])->name('admin.reports');

    Route::get('/suppliers',    [AdminController::class, 'suppliers'])->name('admin.suppliers');
    Route::post('/suppliers', [AdminController::class, 'storeSupplier'])->name('admin.suppliers.store'); // handle POST ✅


    Route::get('/settings',     [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    Route::post('/store-drug',  [DrugController::class, 'storeDrug'])->name('store-drug');
});

// Optional: visiting /admin can bounce to admin login
Route::get('/admin', fn() => redirect()->route('admin.login'));

// Optional fallback (custom 404 view if you have it)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});



Route::get('/reports/export/pdf',  [ReportExportController::class, 'pdf'])->name('reports.export.pdf');
Route::get('/reports/export/xlsx', [ReportExportController::class, 'xlsx'])->name('reports.export.xlsx');
Route::get('/reports/export/csv',  [ReportExportController::class, 'csv'])->name('reports.export.csv');;

// Exports
Route::get('/reports/export/stock.csv',    [ReportExportController::class, 'stockCsv'])->name('reports.stock.csv');
Route::get('/reports/export/valuation',    [ReportExportController::class, 'valuationPrint'])->name('reports.valuation.print');
Route::get('/reports/export/sales.xls',    [ReportExportController::class, 'salesXls'])->name('reports.sales.xls');
