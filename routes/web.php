<?php

use App\Http\Controllers\AsaasWebhookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentalContractController;
use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Módulo de Imóveis
Route::resource('properties', PropertyController::class);

// Módulo de Proprietários
Route::resource('owners', OwnerController::class);

// Módulo de Inquilinos
Route::resource('tenants', TenantController::class);

// Módulo de Contratos de Locação
Route::resource('contracts', RentalContractController::class);
Route::get('/contracts/{contract}/document', [RentalContractController::class, 'document'])
    ->name('contracts.document');
Route::get('/contracts/{contract}/pdf', [RentalContractController::class, 'pdf'])
    ->name('contracts.pdf');
Route::post('/contracts/{contract}/generate-invoices', [RentalContractController::class, 'generateInvoices'])
    ->name('contracts.generate-invoices');
Route::post('/contracts/{contract}/terminate', [RentalContractController::class, 'terminate'])
    ->name('contracts.terminate');

// Módulo Financeiro & Faturas
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
Route::get('/invoices/{invoice}/receipt', [InvoiceController::class, 'receipt'])->name('invoices.receipt');
Route::post('/invoices/{invoice}/pay', [InvoiceController::class, 'registerPayment'])->name('invoices.pay');
Route::post('/invoices/{invoice}/payout', [InvoiceController::class, 'markPayout'])->name('invoices.payout');
Route::post('/invoices/{invoice}/bank-slip', [InvoiceController::class, 'generateBankSlip'])
    ->name('invoices.bank-slip');
Route::post('/webhooks/asaas', AsaasWebhookController::class)->name('webhooks.asaas');

// Módulo de Manutenção e Vistorias
Route::resource('maintenance', MaintenanceRequestController::class)->except(['show']);
