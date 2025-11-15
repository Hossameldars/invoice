<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TabController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Payment_status;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Report_controller;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SectionsController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// if(Route::get('/{page}', [AdminController::class, 'index'])->name('admin.index') != 'login') {
//     // This condition is not necessary in Laravel routing, but included for context.
//     // You can remove it if you want to always allow access to the admin index.
//     Route::get('/{page}', [AdminController::class, 'index'])->name('index');
// }  


Route::resource('invoices', InvoicesController::class)->middleware('auth');
Route::resource('sections', SectionsController::class )->middleware('auth');
Route::get('hos',function(){
    return view('dashboard.invoices.update_statu');
} );
Route::get('section/{id}', [InvoicesController::class, 'getproducts']);
Route::get('invoice_details/{id}',[TabController::class,'getdetails'])->name('invoice_details');
Route::get('view_att/{id}/{name}',[TabController::class,'view_att'])->name('view_att');
Route::get('download/{id}/{name}',[TabController::class,'download'])->name('download');
Route::delete('deleteFile/{id}/{name}',[TabController::class,'deleteFile'])->name('deleteFile');
Route::put('update_status/{id}',[InvoicesController::class,'update_status'])->name('update_status');
Route::resource('products', ProductsController::class);
Route::get('paid_invoices',[Payment_status::class,'paid'])->name('paid_invoices');
Route::get('unpaid_invoices',[Payment_status::class,'unpaid'])->name('unpaid_invoices');
Route::get('partially_paid',[Payment_status::class,'partially_paid'])->name('partially_paid');
Route::get('archive',[Payment_status::class,'archive'])->name('archive');
Route::delete('delete_invoice/{id}',[Payment_status::class,'delete_invoice'])->name('delete_invoice');
Route::get('restore/{id}',[Payment_status::class,'restore'])->name('restore');
Route::get('print_invoice/{id}',[InvoicesController::class,'print_invoice'])->name('print_invoice');
Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', App\Http\Controllers\RoleController::class);
  
});
  Route::resource('users', App\Http\Controllers\UserController::class);
Route::get('report', [Report_controller::class, 'index'])->name('report');
Route::post('Search_invoices', [Report_controller::class, 'Search_invoices'])->name('Search_invoices');
Route::get ('index_customer', [Report_controller::class, 'index_customer'])->name('index_customer');
Route::post('Search_customers', [Report_controller::class, 'Search_customers'])->name('Search_customers');
Route::get('index',[HomeController::class,'index'])->name('index');
Route::get('Read_all',[InvoicesController::class,'ReadAll'])->name('Read_all');
Route::get('Read_mark/{id}',[InvoicesController::class,'ReadMark'])->name('Read_Mark');
require __DIR__.'/auth.php';
