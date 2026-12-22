<?php

use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {

    Route::get('/login', [App\Http\Controllers\Backend\AuthController::class, 'showLoginForm'])->name('login');
    Route::group(['middleware' => 'adminauth'], function () {

        Route::get('/', [\App\Http\Controllers\Backend\HomeController::class, 'index'])->name('dashboard');

        Route::get('district', [\App\Http\Controllers\Backend\DistrictController::class, 'index'])->name('district.index');
        Route::get('city', [\App\Http\Controllers\Backend\CityController::class, 'index'])->name('city.index');
        Route::get('ftp-server', [\App\Http\Controllers\Backend\FtpController::class, 'index'])->name('ftp.index');
        Route::get('live-tv', [\App\Http\Controllers\Backend\LiveTvController::class, 'index'])->name('livetv.index');
        Route::get('quote', [\App\Http\Controllers\Backend\QuoteController::class, 'index'])->name('quote.index');
        Route::get('profile', [\App\Http\Controllers\Backend\ProfileController::class, 'index'])->name('profile.index');
        Route::get('about-page', [\App\Http\Controllers\Backend\AboutController::class, 'index'])->name('about.index');
        Route::get('about-list', [\App\Http\Controllers\Backend\AboutController::class, 'list'])->name('about-list.index');
        Route::get('faq', [\App\Http\Controllers\Backend\FaqController::class, 'index'])->name('faq.index');
        Route::get('brand', [\App\Http\Controllers\Backend\BrandController::class, 'index'])->name('brand.index');
        Route::get('post', [\App\Http\Controllers\Backend\PostController::class, 'index'])->name('post.index');
        Route::get('package', [\App\Http\Controllers\Backend\PackageController::class, 'index'])->name('package.index');


        Route::get('service', [\App\Http\Controllers\Backend\ServiceController::class, 'index'])->name('service.index');
        Route::get('service/create', [\App\Http\Controllers\Backend\ServiceController::class, 'create'])->name('service.create');
        Route::get('service/edit/{id}', [\App\Http\Controllers\Backend\ServiceController::class, 'edit'])->name('service.edit');


        Route::get('media', [\App\Http\Controllers\Backend\ImageController::class, 'index'])->name('media.index');

        Route::prefix('setting')->group(function () {
            Route::get('site', [\App\Http\Controllers\Backend\SettingController::class, 'index'])->name('setting.index');
        });

        Route::prefix('home-page')->group(function () {
            Route::get('banner-section', [\App\Http\Controllers\Backend\HomepageController::class, 'bannerSection'])->name('home.banner');
            Route::get('price-section', [\App\Http\Controllers\Backend\HomepageController::class, 'priceSection'])->name('home.price');
            Route::get('video-section', [\App\Http\Controllers\Backend\HomepageController::class, 'videoSection'])->name('home.video');
            Route::get('service-section', [\App\Http\Controllers\Backend\HomepageController::class, 'serviceSection'])->name('home.service');
            Route::get('cta-section', [\App\Http\Controllers\Backend\HomepageController::class, 'ctaSection'])->name('home.cta');
            Route::get('offer-section', [\App\Http\Controllers\Backend\HomepageController::class, 'offerSection'])->name('home.offer');
            Route::get('top-package-section', [\App\Http\Controllers\Backend\HomepageController::class, 'topPackageSection'])->name('home.toppackage');
        });
    });
});
