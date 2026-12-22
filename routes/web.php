<?php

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

Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
Route::get('sitemap.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'index'])->name('sitemap');
Route::get('robots.txt', [\App\Http\Controllers\Frontend\SitemapController::class, 'robots']);
Route::get('about', [\App\Http\Controllers\Frontend\AboutController::class, 'index'])->name('about');
Route::get('bkash-payment', [\App\Http\Controllers\Frontend\BkashController::class, 'index'])->name('payment');
Route::get('service', [\App\Http\Controllers\Frontend\ServiceController::class, 'index'])->name('service');
Route::get('service/{slug}', [\App\Http\Controllers\Frontend\ServiceController::class, 'show'])->name('service.show');
Route::get('news', [\App\Http\Controllers\Frontend\PostController::class, 'index'])->name('post.index');
Route::get('news/{slug}', [\App\Http\Controllers\Frontend\PostController::class, 'show'])->name('post.show');
Route::get('contact', [\App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact');
Route::get('get-a-quote', [\App\Http\Controllers\Frontend\QuoteController::class, 'index'])->name('quote');

