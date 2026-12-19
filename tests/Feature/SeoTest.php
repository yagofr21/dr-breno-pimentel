<?php

namespace Tests\Feature;

use Illuminate\Contracts\Http\Kernel;
use Tests\TestCase;

class SeoTest extends TestCase
{
    private const BASE = 'https://clinica.example.org';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['app.url' => self::BASE.'/', 'clinic.indexable' => true, 'clinic.phone' => '+5533999999999']);
    }

    public function test_previews_and_unapproved_origins_stay_out_of_the_sitemap(): void
    {
        $this->assertProtected();
        $this->app->instance('env', 'production');
        config(['clinic.indexable' => false]);
        $this->assertProtected();
        config(['clinic.indexable' => true]);
        foreach (['', 'https://localhost', 'http://clinica.example.org', 'https://127.0.0.1', 'https://[::1]', 'https://intranet.local', 'https://user@clinica.example.org', 'https://clinica.example.org/?utm=1', 'https://clinica.example.org#part', 'https://clinica.example.org/path'] as $origin) {
            config(['app.url' => $origin]);
            $this->assertProtected();
        }
    }

    private function assertProtected(): void
    {
        $this->get(self::BASE.'/')->assertOk()->assertSee('noindex,nofollow');
        $this->get(self::BASE.'/robots.txt')->assertSee('Allow: /')->assertDontSee('Sitemap:');
        $this->get(self::BASE.'/sitemap.xml')->assertOk()->assertDontSee('<loc>', false);
    }

    public function test_production_emits_only_canonical_pages_and_linked_entities(): void
    {
        $this->app->instance('env', 'production');
        $this->get(self::BASE.'/robots.txt')->assertSee('Sitemap: '.self::BASE.'/sitemap.xml');
        $map = simplexml_load_string($this->get(self::BASE.'/sitemap.xml')->assertOk()->getContent());
        $paths = ['/', '/tratamento-de-canal', '/endodontia-microscopica', '/contato'];
        $this->assertSame(array_map(fn ($path) => self::BASE.$path, $paths), array_map('strval', $map->xpath('//*[local-name()="loc"]')));
        $descriptions = [];
        foreach ($paths as $path) {
            $url = self::BASE.$path;
            $html = $this->get($url.'?utm_source=mapa')->assertOk()->assertDontSee('noindex')->assertDontSee('utm_source')
                ->assertSee('href="'.$url.'"', false)->assertSee('content="'.$url.'"', false)
                ->assertSee('wa.me/')->assertSee('Clínica Value')->assertSee('Teófilo Otoni')->getContent();
            $document = new \DOMDocument;
            $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
            $doc = new \DOMXPath($document);
            $this->assertCount(1, $doc->query('//link[@rel="canonical"]'));
            $this->assertSame(1, substr_count($doc->evaluate('string(//title)'), 'Dr. Breno Pimentel'));
            $descriptions[] = $doc->evaluate('string(//meta[@name="description"]/@content)');
            $graph = json_decode($doc->evaluate('string(//script[@type="application/ld+json"])'), true, flags: JSON_THROW_ON_ERROR)['@graph'];
            $types = array_column($graph, null, '@type');
            $this->assertSame($types['Dentist']['@id'], $types['Person']['worksFor']['@id']);
            $this->assertSame('PostalAddress', $types['Dentist']['address']['@type']);
            $this->assertSame('BR', $types['Dentist']['address']['addressCountry']);
            $this->assertSame($url, $types['WebPage']['url']);
            $this->assertSame($types['WebSite']['@id'], $types['WebPage']['isPartOf']['@id']);
            $this->assertSame($path !== '/', isset($types['BreadcrumbList']));
            $this->assertSame($path !== '/', $doc->query('//*[@aria-current="page"]')->count() === 1);
        }
        $this->assertCount(4, array_unique($descriptions));
    }

    public function test_host_and_slash_normalization_never_redirects_to_an_unknown_host(): void
    {
        $this->app->instance('env', 'production');
        $this->get('https://unknown.example.org/')->assertOk()->assertSee('noindex')->assertSee('href="'.self::BASE.'/"', false);
        $this->get('https://unknown.example.org/sitemap.xml')->assertDontSee('<loc>', false);
        $this->get(self::BASE.'/contato/?utm_source=mapa')->assertMovedPermanently()->assertRedirect(self::BASE.'/contato?utm_source=mapa');
        config(['clinic.redirect_hosts' => ['old.example.org']]);
        $this->get('https://old.example.org/contato')->assertRedirect(self::BASE.'/contato');
        $this->get(self::BASE.'/contato')->assertOk();
        config(['clinic.indexable' => false]);
        $this->get('https://old.example.org/contato')->assertOk()->assertSee('noindex');
    }

    public function test_audit_distinguishes_preview_from_publication(): void
    {
        $this->artisan('seo:audit')->assertSuccessful();
        $this->artisan('seo:audit --expect-indexable')->assertFailed();
        $this->app->instance('env', 'production');
        $this->artisan('seo:audit --expect-indexable')->assertSuccessful();
        config(['app.url' => 'http://localhost']);
        $this->artisan('seo:audit --expect-indexable')->assertFailed();
    }

    public function test_audit_rejects_rendered_conflicts_even_when_configuration_is_valid(): void
    {
        $this->app->instance('env', 'production');
        $this->app->make(Kernel::class)->pushMiddleware(SeoRegression::class);
        $this->artisan('seo:audit --expect-indexable')
            ->expectsOutputToContain('X-Robots-Tag bloqueante')
            ->expectsOutputToContain('canonical divergente')
            ->expectsOutputToContain('JSON-LD inválido')
            ->expectsOutputToContain('link interno ou âncora sem destino')
            ->expectsOutputToContain('sitemap.xml com URLs')
            ->assertFailed();
    }

    public function test_http_and_forwarded_requests_do_not_loop(): void
    {
        $this->app->instance('env', 'production');
        $this->get('http://clinica.example.org/contato')->assertRedirect(self::BASE.'/contato');
        $this->withHeader('X-Forwarded-Proto', 'https')->get('http://clinica.example.org/contato')->assertOk();
    }

    public function test_demo_is_labeled_and_strict_audit_requires_a_contact_channel(): void
    {
        $this->app->instance('env', 'production');
        config(['clinic.phone' => null, 'clinic.booking' => null]);
        $this->get(self::BASE.'/contato')->assertSee('Simular WhatsApp')->assertDontSee('wa.me/');
        $this->artisan('seo:audit --expect-indexable')->assertFailed();
        config(['clinic.booking' => 'https://example.org/agenda']);
        $this->artisan('seo:audit --expect-indexable')->assertSuccessful();
    }
}

class SeoRegression
{
    public function handle($request, $next)
    {
        $response = $next($request);
        if ($request->is('contato')) {
            $response->headers->set('X-Robots-Tag', 'googlebot: noindex');
            $response->setContent(str_replace(['rel="canonical" href="https:', 'href="/#breno"', '"@graph"'], ['rel="canonical" href="http:', 'href="/#inexistente"', '"broken"'], $response->getContent()));
        }
        if ($request->is('sitemap.xml')) {
            $response->setContent(str_replace('/contato','/duplicada',$response->getContent()));
        }

        return $response;
    }
}
