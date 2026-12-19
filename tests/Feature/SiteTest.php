<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteTest extends TestCase
{
    public function test_public_pages(): void
    {
        $this->withoutVite();
        $map = $this->get('/sitemap.xml')->assertOk();
        $titles = [];
        foreach (['/', '/tratamento-de-canal', '/endodontia-microscopica', '/contato'] as $path) {
            $url = rtrim(config('app.url'), '/').$path;
            $map->assertSee($url);
            $html = $this->get($path)->assertOk()->assertSee('noindex')->assertSee('og:description')
                ->assertSee('rel="canonical" href="'.$url.'"', false)->assertSee('CRO-MG 70047')
                ->assertSee('/contato')->assertSee('/tratamento-de-canal')->getContent();
            $this->assertSame(1, substr_count($html, '<h1'));
            preg_match('~<title>(.*?)</title>~s', $html, $m);
            $titles[] = $m[1];
            preg_match('~application/ld\+json">(.*?)</script>~s', $html, $m);
            $this->assertSame(['Person', 'Dentist'], array_column(json_decode($m[1], true)['@graph'], '@type'));
        }
        $this->assertCount(4, array_unique($titles));
        $this->assertSame('Tratamento de canal em Teófilo Otoni | Dr. Breno Pimentel', $titles[0]);
        $this->get('/robots.txt')->assertSee('sitemap.xml');
        config(['clinic.indexable' => true]);
        $this->get('/')->assertSee('noindex');
        $this->app->instance('env', 'production');
        $this->get('/')->assertDontSee('noindex');
    }

    public function test_contacts(): void
    {
        $this->withoutVite();
        foreach (['', 'invalid', '+55000', '1234567890123456'] as $value) {
            config(['clinic.phone' => $value, 'clinic.booking' => 'http://example.test']);
            $this->get('/contato')->assertSee('Simulação')->assertDontSee('wa.me')->assertDontSee('example.test')->assertSee('destination=Av.%20Dr.');
        }
        config(['clinic.phone' => '+5533999999999', 'clinic.booking' => 'https://example.test/agenda']);
        $this->get('/contato')->assertSee('https://example.test/agenda')->assertSee('wa.me/5533999999999?text=Ol%C3%A1')
            ->assertSee('hoje%3F')->assertDontSee('Simulação')->assertDontSee('%20dor');
    }
}
