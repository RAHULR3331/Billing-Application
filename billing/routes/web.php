<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackupController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Customer routing
// Customer routing
Route::get('/customer/add', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customer/store', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customer/view', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

// Item routing
Route::get('/item/add', [ItemController::class, 'create'])->name('items.create');
Route::post('/item/store', [ItemController::class, 'store'])->name('items.store');
Route::get('/item/view', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::put('/items/{id}', [ItemController::class, 'update'])->name('items.update');
Route::delete('/items/{id}', [ItemController::class, 'destroy'])->name('items.destroy');

// Bill routing
Route::get('/bill/create', [BillController::class, 'create'])->name('bill.create');
Route::post('/bills/store', [BillController::class, 'store'])->name('bills.store');
Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
Route::get('/bills/{bill}/pdf', [BillController::class, 'pdf'])->name('bills.pdf');
Route::get('/export-bills-csv', [BillController::class, 'exportCsv'])->name('bills.export.csv');

// Report routing
Route::get('/reports/customer', [ReportController::class, 'customerReportForm'])->name('reports.customer');
Route::post('/reports/customer', [ReportController::class, 'customerReport'])->name('reports.customer.generate');
Route::get('/reports/customer/pdf', [ReportController::class, 'customerReportPdf'])->name('reports.customer.pdf');
Route::get('/reports/customer/excel', [ReportController::class, 'customerExcel'])->name('reports.customer.excel');

// Item Report routes
Route::get('/reports/item', [ReportController::class, 'itemReportForm'])->name('reports.item');
Route::post('/reports/item', [ReportController::class, 'itemReportGenerate'])->name('reports.item.generate');
Route::get('/reports/item/pdf', [ReportController::class, 'itemReportPdf'])->name('reports.item.pdf');
Route::get('/reports/item/excel', [ReportController::class, 'itemReportExcel'])->name('reports.item.excel');

//Backup
Route::get('/backup', [BackupController::class, 'form'])->name('backup.form');
Route::post('/backup', [BackupController::class, 'generate'])->name('backup.generate');
