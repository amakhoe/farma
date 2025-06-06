<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\MedicinasController;
use App\Http\Controllers\MedsStockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\websitecontroller;
use App\Http\Controllers\PurchaseController;






Route::get('/', [AuthController::class, 'login']);
Route::post('login', [AuthController::class, 'loginpost']);

Route::get('logout', [AuthController::class, 'logout']);


Route::group(['middleware' => 'admin'], function(){
    //Registro de usuarios
    Route::get('registro', [AuthController::class, 'in']);
    Route::post('registro', [AuthController::class, 'reg']);

    //dashboarf
    Route::get('admin/', [DashboardController::class, 'Dashboard']);

    //seccao de clientes
    Route::get('admin/clientes', [ClientesController::class, 'index_custumer']);
    Route::get('admin/clientes/add', [ClientesController::class, 'add_index']);
    Route::post('admin/clientes/add', [ClientesController::class, 'add_customers']);
    Route::get('admin/clientes/edit/{md_id}', [ClientesController::class, 'edit_custumer']);
    Route::post('admin/clientes/edit/{id}', [ClientesController::class, 'edit_cliente']);
    Route::get('admin/clientes/delete/{id}', [ClientesController::class, 'client_Delete']);

    //seccao de medicamentos
    Route::get('admin/meds', [MedicinasController::class, 'index_meds']);
    Route::get('admin/meds/add', [MedicinasController::class, 'add_index']);
    Route::post('admin/meds/add', [MedicinasController::class, 'add_meds']);
    Route::get('admin/meds/edit/{id}', [MedicinasController::class, 'edit_page']);
    Route::post('admin/meds/edit/{id}', [MedicinasController::class, 'edit_meds']);
    Route::get('admin/meds/delete/{id}', [MedicinasController::class, 'delete_Meds']);

    //stock de farmacos
    Route::get('admin/stock', [MedsStockController::class, 'index_stock']);
    Route::get('admin/stock/add', [MedsStockController::class, 'add_stock']);
    Route::post('admin/stock/add', [MedsStockController::class, 'add_stocks']);
    Route::get('admin/stock/edit/{id}', [MedsStockController::class, 'edit_page']);
    Route::post('admin/stock/edit/{id}', [MedsStockController::class, 'edit_medsto']);
    Route::get('admin/stock/delete/{id}', [MedsStockController::class, 'delete_Stock']);
    Route::get('admin/stock/pdfgenerator', [MedsStockController::class, 'pdfgen']);

      //seccao de medicamentos
      Route::get('admin/supplier', [SupplierController::class, 'index']);
      Route::get('admin/supplier/add', [SupplierController::class, 'a_supplier']);
      Route::post('admin/supplier/add', [SupplierController::class, 'add_supplier']);
      Route::get('admin/supplier/edit/{id}', [SupplierController::class, 'edit_page']);
      Route::post('admin/supplier/edit/{id}', [SupplierController::class, 'edit_meds']);
      Route::get('admin/supplier/delete/{id}', [SupplierController::class, 'delete_for']);
      Route::get('admin/supplier/pdfgenerator', [SupplierController::class, 'pdfgen']);

      //seccao de perfil admin
      Route::get('admin/perfil', [DashboardController::class, 'my_account']);
      Route::post('admin/perfil/add', [DashboardController::class, 'perfil']);

      //seccao das faturas
      Route::get('admin/credito', [InvoiceController::class, 'index']);
      Route::get('admin/credito/add', [InvoiceController::class, 'create']);
      Route::post('admin/credito/add', [InvoiceController::class, 'store']);
      Route::get('admin/credito/edit/{id}', [InvoiceController::class, 'edit_page']);
      Route::post('admin/credito/edit/{id}', [InvoiceController::class, 'edit']);
      Route::get('admin/credito/delete/{id}', [InvoiceController::class, 'delete_for']);
      Route::get('admin/credito/pdfgenerator', [InvoiceController::class, 'pdfgen']);

       //seccao de pagamento
      Route::get('admin/pagamento', [PurchaseController::class, 'index']);
      Route::get('admin/pagamento/add', [PurchaseController::class, 'create']);
      Route::post('admin/pagamento/add', [PurchaseController::class, 'store']);
      Route::get('admin/pagamento/edit/{id}', [PurchaseController::class, 'edit_pag']);
      Route::post('admin/pagamento/edit/{id}', [PurchaseController::class, 'edit']);
      Route::get('admin/pagamento/delete/{id}', [PurchaseController::class, 'delete_for']);
      Route::get('admin/pagamento/pdfgenerator', [PurchaseController::class, 'pdfgen']);
      //seccao de perfil admin
      Route::get('admin/web', [websitecontroller::class, 'index']);
      Route::post('admin/web/add', [websitecontroller::class, 'save']);

});
