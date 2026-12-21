<?php

namespace App\Console\Commands;

use App\Support\ContactChannels;
use App\Support\SiteSeo;
use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SeoAudit extends Command
{
    protected $signature = 'seo:audit {--expect-indexable : Exigir publicação sem bloqueios}';

    protected $description = 'Audita páginas, links e rastreamento pelo kernel HTTP local, sem consultar serviços externos';

    public function handle(Kernel $kernel, SiteSeo $seo, ContactChannels $channels): int
    {
        $base = $seo->origin();
        $origin = $base ?? 'http://localhost';
        $public = $seo->approved();
        $strict = $this->option('expect-indexable');
        $issues = [];
        $pages = [];
        $rows = [];
        $seen = [];
        $incoming = [];
        $this->info('Auditoria interna do Laravel • sem acesso à rede, CDN ou Search Console');
        $this->line('Origem: '.($base ?? 'APP_URL inválida').' | '.($public ? 'publicação' : 'prévia protegida'));
        if (! $base || (app()->environment('production') && config('clinic.indexable') === true && ! $seo->validProductionOrigin())) {
            $issues[] = 'APP_URL inválida para a política atual.';
        }
        if ($strict && ! $public) {
            $issues[] = 'Indexação bloqueada. Confira APP_ENV=production, SITE_INDEXABLE=true e APP_URL HTTPS aprovada.';
        }
        foreach (['robots.txt', 'sitemap.xml'] as $file) {
            if (is_file(public_path($file))) {
                $issues[] = "public/{$file} pode sobrepor a rota.";
            }
        }

        $original = app('request');
        try {
            foreach ([...array_column(SiteSeo::PAGES, 0), '/robots.txt', '/sitemap.xml'] as $path) {
                $response = $kernel->handle(Request::create($origin.$path, 'GET'));
                $pages[$path] = $response;
                if ($response->getStatusCode() !== 200) {
                    $issues[] = "$path HTTP ".$response->getStatusCode();
                }
                $header = implode(',', $response->headers->all('X-Robots-Tag'));
                if (($public || $strict) && $this->blocked($header)) {
                    $issues[] = "$path X-Robots-Tag bloqueante.";
                }
            }
        } finally {
            app()->instance('request', $original);
        }
        $ids = [];
        $links = [];
        foreach (SiteSeo::PAGES as $name => [$path,$expectedTitle]) {
            $response = $pages[$path];
            $doc = new DOMDocument;
            if (! $response->getContent() || ! $doc->loadHTML($response->getContent(), LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR)) {
                $issues[] = "$path HTML vazio ou inválido.";

                continue;
            }
            $xpath = new DOMXPath($doc);
            $one = function (string $expr, string $label) use ($xpath, &$issues, $path) {
                $list = $xpath->query($expr);
                $value = trim($list->item(0)?->textContent ?? '');
                if ($list->length !== 1 || $value === '') {
                    $issues[] = "$path $label ausente, vazio ou duplicado.";
                }

                return $value;
            };
            $title = $one('//head/title', 'title');
            $desc = $one('//head/meta[@name="description"]/@content', 'description');
            $h1 = $one('//h1', 'H1');
            if ($title !== $expectedTitle.' | '.config('clinic.name')) {
                $issues[] = "$path title inesperado.";
            }
            if ($one('/html/@lang', 'idioma') !== 'pt-BR') {
                $issues[] = "$path idioma incorreto.";
            }
            foreach (['title' => $title, 'description' => $desc, 'H1' => $h1] as $key => $value) {
                if (isset($seen[$key][$value])) {
                    $issues[] = "$path $key repetido em ".$seen[$key][$value];
                }
                $seen[$key][$value] = $path;
            }
            $robots = $one('//head/meta[@name="robots"]/@content', 'robots');
            if (! $public && ! preg_match('/\b(noindex|none)\b/i', $robots)) {
                $issues[] = "$path prévia sem noindex.";
            }
            foreach ($xpath->query('//meta[@name]') as $meta) {
                $agent = strtolower($meta->getAttribute('name'));
                if (($public || $strict) && in_array($agent, ['robots', 'googlebot'], true) && $this->blocked($meta->getAttribute('content'))) {
                    $issues[] = "$path meta $agent bloqueante.";
                }
            }
            $url = $origin.$path;
            $canonical = $one('//head/link[@rel="canonical"]/@href', 'canonical');
            if ($canonical !== $url) {
                $issues[] = "$path canonical divergente.";
            }
            foreach (['url' => $url, 'title' => $title, 'description' => $desc, 'type' => 'website', 'locale' => 'pt_BR'] as $property => $expected) {
                if ($one("//head/meta[@property='og:$property']/@content", "og:$property") !== $expected) {
                    $issues[] = "$path og:$property divergente.";
                }
            }
            $image = $one('//head/meta[@property="og:image"]/@content', 'og:image');
            if (! str_starts_with($image, $origin.'/images/') || ! is_file(public_path(substr($image, strlen($origin))))) {
                $issues[] = "$path og:image inválida.";
            }
            $json = $one('//script[@type="application/ld+json"]', 'JSON-LD');
            $schema = json_decode($json, true);
            if (! is_array($schema) || $schema != $seo->graph($origin, $name, config('clinic'))) {
                $issues[] = "$path JSON-LD inválido ou divergente do cadastro.";
            }
            foreach ($xpath->query('//*[@id]') as $node) {
                $ids[$path][] = $node->getAttribute('id');
            }
            foreach ($xpath->query('//a[@href]') as $link) {
                $href = trim($link->getAttribute('href'));
                if (str_starts_with($href, $origin.'/')) {
                    $href = substr($href, strlen($origin));
                }
                if (preg_match('~^https?://~i', $href)) {
                    continue;
                }
                if ($href === '' || ! in_array($href[0], ['/', '#', '?'], true) || str_starts_with($href, '//')) {
                    $issues[] = "$path link interno vazio ou não canônico.";

                    continue;
                }
                $target = parse_url($href, PHP_URL_PATH) ?: $path;
                $links[] = [$path, $target, parse_url($href, PHP_URL_FRAGMENT)];
                if ($target !== $path) {
                    $incoming[$target] = true;
                }
            }
            if ($name === 'home') {
                $films = $xpath->query('//video[@data-film]');
                if ($films->length !== 2) {
                    $issues[] = 'A home deve conter os dois vídeos.';
                }
                foreach ($films as $film) {
                    foreach (['data-film', 'data-poster'] as $attr) {
                        $file = $film->getAttribute($attr);
                        if (! str_starts_with($file, '/media/breno-v2/') || ! is_file(public_path($file))) {
                            $issues[] = "Mídia da home ausente ($attr).";
                        }
                    }
                }
            }
            foreach ($xpath->query('//img') as $img) {
                if (($img->getAttribute('src') !== '/mark.svg' && trim($img->getAttribute('alt')) === '') || ! $img->hasAttribute('alt') || ! $img->getAttribute('width') || ! $img->getAttribute('height') || ! is_file(public_path($img->getAttribute('src')))) {
                    $issues[] = "$path imagem local ausente ou sem atributos.";
                }
            }
            if ($xpath->query('//*[@data-demo or @id="demo"]')->length) {
                if ($public || $strict) {
                    $issues[] = "$path simulação de contato na publicação.";
                } elseif ($name === 'contact') {
                    $this->warn('WhatsApp em simulação. Não contar como conversão.');
                }
            }
            if ($public || $strict) {
                $direct = false;
                foreach ($xpath->query('//a[@data-contact]') as $link) {
                    $href = $link->getAttribute('href');
                    $valid = match ($link->getAttribute('data-contact')) {
                        'booking' => $href === $channels->booking,
                        'whatsapp' => $channels->whatsapp && str_starts_with($href, $channels->whatsapp.'?text='),
                        default => false,
                    };
                    if (! $valid) {
                        $issues[] = "$path destino de contato inválido.";
                    } elseif ($xpath->query('ancestor::main', $link)->length) {
                        $direct = true;
                    }
                }
                if (! $direct) {
                    $issues[] = "$path Nenhum contato direto configurado.";
                }
            }
            $rows[] = [$path, $response->getStatusCode(), $robots, $response->headers->get('X-Robots-Tag', '—'), $canonical === $url ? 'próprio' : 'revisar'];
        }
        foreach ($links as [$from,$target,$fragment]) {
            if (! isset($pages[$target]) || ($fragment !== null && ! in_array(rawurldecode($fragment), $ids[$target] ?? [], true))) {
                $issues[] = "$from link interno ou âncora sem destino em $target.";
            }
        }
        foreach (array_column(SiteSeo::PAGES, 0) as $path) {
            if (! isset($incoming[$path])) {
                $issues[] = "$path sem links internos de entrada.";
            }
        }
        $this->table(['Rota', 'HTTP', 'Robots', 'X-Robots-Tag', 'Canonical'], $rows);
        $issues = [...$issues, ...$this->crawlIssues($pages['/robots.txt'], $pages['/sitemap.xml'], $origin, $public)];
        foreach (array_unique($issues) as $issue) {
            $this->error($issue);
        }
        if ($issues) {
            return self::FAILURE;
        }
        $this->info('HTML, metadados, JSON-LD, links, robots.txt e sitemap coerentes com a política local.');

        return self::SUCCESS;
    }

    private function blocked(string $directives): bool
    {
        return (bool) preg_match('/\b(noindex|nofollow|none|unavailable_after)\b/i', $directives);
    }

    private function crawlIssues(Response $robots, Response $map, string $origin, bool $public): array
    {
        $issues = [];
        $expected = "User-agent: *\nAllow: /".($public ? "\nSitemap: $origin/sitemap.xml" : '');
        if (trim($robots->getContent()) !== $expected || ! str_starts_with($robots->headers->get('Content-Type', ''), 'text/plain')) {
            $issues[] = 'robots.txt divergente ou bloqueante.';
        }
        $xml = new DOMDocument;
        if (! $map->getContent() || ! $xml->loadXML($map->getContent(), LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)
            || $xml->documentElement->localName !== 'urlset' || $xml->documentElement->namespaceURI !== 'http://www.sitemaps.org/schemas/sitemap/0.9'
            || ! str_contains($map->headers->get('Content-Type', ''), 'xml')) {
            return [...$issues, 'sitemap.xml inválido.'];
        }
        $expected = $public ? array_map(fn ($page) => $origin.$page[0], SiteSeo::PAGES) : [];
        $actual = [];
        foreach ($xml->getElementsByTagName('loc') as $loc) {
            $actual[] = $loc->textContent;
        }
        sort($expected);
        sort($actual);
        if ($expected !== $actual || count($actual) !== $xml->getElementsByTagName('url')->length) {
            $issues[] = 'sitemap.xml com URLs ausentes, duplicadas ou não canônicas.';
        }

        return $issues;
    }
}
