<?php

use App\Http\Controllers\SiteController;
use App\Http\Middleware\PublicPageHeaders;
use App\Support\SiteSeo;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Keep the stateless exclusions on individual GET/HEAD routes only.
$paths = ['robots' => '/robots.txt', 'sitemap' => '/sitemap.xml'];
foreach (SiteSeo::PAGES as $name => [$path]) {
    $paths[$name] = $path;
}

foreach ($paths as $name => $path) {
    Route::get($path, SiteController::class)
        ->name($name)
        ->middleware(PublicPageHeaders::class)
        ->withoutMiddleware([
            StartSession::class,
            ShareErrorsFromSession::class,
            PreventRequestForgery::class,
        ]);
}
