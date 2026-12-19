<?php

use App\Http\Controllers\SiteController;
use App\Support\SiteSeo;
use Illuminate\Support\Facades\Route;

foreach (SiteSeo::PAGES as $name => [$path]) {
    Route::get($path, SiteController::class)->name($name);
}
Route::get('/robots.txt', SiteController::class)->name('robots');
Route::get('/sitemap.xml', SiteController::class)->name('sitemap');
