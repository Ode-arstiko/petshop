<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustServiceController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KasirController;
use App\Models\Configurations;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function (){
    return view('auth.login', $data = ['configuration' => Configurations::first()]);
})->name('login');

Route::post('/login/do', [AuthController::class, 'doLogin']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::put('/auth/edit/user/{id}', [AuthController::class, 'edit_user']);

Route::middleware(['auth'])->group(function() {
    Route::middleware(['role:admin'])->group(function() {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/users/add', [AdminController::class, 'add'])->name('admin.users.add');
        Route::post('/admin/users/add/create', [AdminController::class, 'create']);
        Route::delete('/admin/users/delete/{id}', [AdminController::class, 'delete']);
        Route::get('/admin/users/edit/{id}', [AdminController::class, 'edit']);
        Route::put('/admin/users/update/{id}', [AdminController::class, 'update']);

        Route::get('/admin/services', [AdminController::class, 'services']);
        Route::get('/admin/services/add', [AdminController::class, 'services_add']);
        Route::post('/admin/services/create', [AdminController::class, 'services_create']);
        Route::delete('/admin/services/delete/{id}', [AdminController::class, 'services_delete']);
        Route::get('/admin/services/edit/{id}', [AdminController::class, 'services_edit']);
        Route::put('/admin/services/edit/{id}', [AdminController::class, 'services_update']);

        Route::put('/admin/configuration/update', [AdminController::class, 'config_update']);

        Route::get('/admin/sales-report', [AdminController::class, 'salesreport']);
        Route::post('/admin/sales-report/create', [AdminController::class, 'salesreport_create']);
        Route::get('/admin/sales-report/details/{periode}', [AdminController::class, 'salesreport_details']);
        Route::delete('/admin/sales-report/delete/{id}', [AdminController::class, 'salesreport_delete']);
        Route::get('/admin/sales-report/details/invoice/{note}', [AdminController::class, 'salesreport_invoice']);
        Route::get('/admin/sales-report/printPDF/{periode}', [AdminController::class, 'print_pdf']);

        Route::get('/admin/service-report', [AdminController::class, 'servicereport']);
        Route::post('/admin/service-report/create', [AdminController::class, 'servicereport_create']);
        Route::get('/admin/service-report/details/{periode}', [AdminController::class, 'servicereport_details']);
        Route::delete('/admin/service-report/delete/{id}', [AdminController::class, 'servicereport_delete']);
        Route::get('/admin/service-report/printPDF/{periode}', [AdminController::class, 'print_pdf_ser']);
    });

    Route::middleware(['role:kasir'])->group(function() {
        Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.dashboard');
        Route::get('/kasir/products', [KasirController::class, 'products']);
        Route::get('/kasir/products/add', [KasirController::class, 'add']);
        Route::post('/kasir/products/create', [KasirController::class, 'create']);
        Route::get('/kasir/products/detail/{id}', [KasirController::class, 'detail']);
        Route::delete('/kasir/products/delete/{id}', [KasirController::class, 'delete']);
        Route::get('/kasir/products/edit/{id}', [KasirController::class, 'edit']);
        Route::put('/kasir/products/update/{id}', [KasirController::class, 'update']);

        Route::get('/kasir/customers', [KasirController::class, 'customers']);
        Route::get('/kasir/customers/add', [KasirController::class, 'customers_add']);
        Route::post('/kasir/customers/create', [KasirController::class, 'customers_create']);
        Route::get('/kasir/customers/edit/{id}', [KasirController::class, 'customers_edit']);
        Route::put('/kasir/customers/update/{id}', [KasirController::class, 'customers_update']);
        Route::delete('/kasir/customers/delete/{id}', [KasirController::class, 'customers_delete']);

        Route::get('/kasir/transactions', [KasirController::class, 'transactions']);
        Route::post('/kasir/transactions/add/{id}', [KasirController::class, 'transactions_add']);
        Route::get('/kasir/transactions/penjualan', [KasirController::class, 'transactions_penjualan']);
        Route::get('/kasir/transactions/cancle', [KasirController::class, 'transactions_cancle']); 
        Route::post('/kasir/transactions/cart', [KasirController::class, 'transactions_cart']);
        Route::delete('/kasir/transactions/delete_items/{id}', [KasirController::class, 'transactions_delete_items']);
        Route::put('/kasir/transactions/update_amount/{id}', [KasirController::class, 'transactions_update_amount']);
        Route::post('/kasir/transactions/payment', [KasirController::class, 'transactions_payment']);
        Route::delete('/kasir/transactions/delete/{id}', [KasirController::class, 'transactions_delete']);
        Route::get('/kasir/transactions/invoice/{note}', [KasirController::class, 'transactions_invoice']);
        Route::get('/kasir/transactions/note/{note}', [KasirController::class, 'transaction_note']);
    });

    Route::middleware(['role:dokter'])->group(function() {
        Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.dashboard');
        Route::get('/dokter/task', [DokterController::class, 'task']);
        Route::get('/dokter/task/finish/{id}', [DokterController::class, 'task_finish']);
    });

    Route::middleware(['role:customer_service'])->group(function() {
        Route::get('/customer-service', [CustServiceController::class, 'index'])->name('custService.dashboard');
        Route::get('/customer-service/pets', [CustServiceController::class, 'pets']);
        Route::get('/customer-service/pets/add', [CustServiceController::class, 'pets_add']);
        Route::post('/customer-service/pets/create', [CustServiceController::class, 'pets_create']);
        Route::get('/customer-service/pets/detail/{id}', [CustServiceController::class, 'pets_detail']);
        Route::get('/customer-service/pets/detail-gambar/{id}', [CustServiceController::class, 'pets_img_detail']);
        Route::get('/customer-service/pets/delete/{id}', [CustServiceController::class, 'pets_delete']);
        Route::get('/customer-service/pets/edit/{id}', [CustServiceController::class, 'pets_edit']);
        Route::put('/customer-service/pets/update/{id}', [CustServiceController::class, 'pets_update']);

        Route::get('/customer-service/customers', [CustServiceController::class, 'customers']);
        Route::get('/customer-service/customers/add', [CustServiceController::class, 'customers_add']);
        Route::post('/customer-service/customers/create', [CustServiceController::class, 'customers_create']);
        Route::get('/customer-service/customers/edit/{id}', [CustServiceController::class, 'customers_edit']);
        Route::put('/customer-service/customers/update/{id}', [CustServiceController::class, 'customers_update']);
        Route::delete('/customer-service/customers/delete/{id}', [CustServiceController::class, 'customers_delete']);

        Route::get('/customer-service/reservations', [CustServiceController::class, 'reservations']);
        Route::post('/customer-service/reservations/select/{id}', [CustServiceController::class, 'reservations_select']);
        Route::post('/customer-service/reservations/create', [CustServiceController::class, 'reservations_create']);
        Route::get('/customer-service/reservations/edit/{id}', [CustServiceController::class, 'reservations_edit']);
        Route::put('/customer-service/reservations/update/{id}', [CustServiceController::class, 'reservations_update']);
        Route::get('/customer-service/reservation/cancelReser/{id}', [CustServiceController::class, 'reservations_cancelReser']);
    });
});