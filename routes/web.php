<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\PageContentController;
use App\Http\Controllers\Backend\PageController;
use App\Http\Controllers\HomeController;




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

// ================= FRONTEND ROUTES =================

// Route::get('/', function () {
//     return view('frontend.pages.home');
// });

Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::get('home', [FrontendController::class, 'home'])->name('home');
Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('contact');

Route::get('/drawing', [FrontendController::class, 'drawing'])->name('drawing');

Route::get('/ceramic', [FrontendController::class, 'ceramics'])->name('ceramics');
Route::get('/painting', [FrontendController::class, 'painting'])->name('painting');

Route::get('/detail/{id}', [FrontendController::class, 'detail'])->name('detail');


// ================= BACKEND ROUTES =================

// Admin Auth
Route::get('/admin', [AdminController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin_auth', [AdminController::class, 'authlogin'])->name('backend.auth');
Route::get('/admin-logout', [AdminController::class, 'logout'])->name('backend.logout');

// Dashboard
Route::get('/dashboard', [AdminController::class, 'admin'])->name('admin.master');

// Page Category
Route::get('/page-categories', [PageController::class, 'index'])->name('page-category');
Route::get('/content-by-page/{id}', [PageController::class, 'view'])->name('page-content');


// Page Content Management
Route::group(['prefix' => 'admin'], function () {
    Route::group(['prefix' => 'page-content-management'], function () {
        Route::post('/store', [PageContentController::class, 'store'])->name('pageContent.store');
        Route::get('/index', [PageContentController::class, 'index'])->name('pageContent.index');
        Route::get('/edit/{id}', [PageContentController::class, 'edit'])->name('pageContent.edit');
        Route::put('/update/{id}', [PageContentController::class, 'update'])->name('pageContent.update');
        Route::delete('/delete/{id}', [PageContentController::class, 'destroy'])->name('pageContent.destroy');
    });
});
