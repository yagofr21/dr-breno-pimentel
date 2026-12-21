<?php

namespace Tests\Feature;

use App\Support\SiteSeo;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicHttpTest extends TestCase
{
    public function test_public_reads_are_stateless(): void
    {
        $this->withoutVite();
        foreach ([...array_column(SiteSeo::PAGES, 0), '/robots.txt', '/sitemap.xml'] as $path) {
            foreach (['GET', 'HEAD'] as $method) {
                $response = $this->call($method, $path)->assertOk();
                $this->assertEmpty($response->headers->getCookies(), "$method $path");
                $response->assertHeader('X-Content-Type-Options', 'nosniff')
                    ->assertHeader('Referrer-Policy', 'no-referrer');
            }
        }
    }

    public function test_web_writes_keep_their_session_and_request_protection(): void
    {
        $route = Route::post('/test-write', fn () => 'ok')->middleware('web');
        $this->post('/contato')->assertStatus(405);
        $stack = Route::getFacadeRoot()->gatherRouteMiddleware($route);
        $this->assertContains(StartSession::class, $stack);
        $this->assertContains(PreventRequestForgery::class, $stack);
        $this->app->instance('env', 'production');
        $this->post('/test-write')->assertStatus(419);
    }
}
