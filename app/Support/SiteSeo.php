<?php

namespace App\Support;

use Illuminate\Http\Request;

final class SiteSeo
{
    public const PAGES = [
        'home' => ['/', 'Tratamento de canal em Teófilo Otoni', 'Conheça o Dr. Breno Pimentel e saiba como solicitar uma avaliação para tratamento de canal na Clínica Value, no Centro de Teófilo Otoni.', 9364, 'Início'],
        'canal' => ['/tratamento-de-canal', 'Tratamento de canal e primeira consulta', 'Recebeu um encaminhamento? Veja o que levar à primeira consulta, o que perguntar ao dentista e como combinar as etapas e os retornos.', 9373, 'Tratamento de canal'],
        'micro' => ['/endodontia-microscopica', 'Endodontia microscópica em Teófilo Otoni', 'Veja o Dr. Breno Pimentel ao microscópio na Clínica Value e entenda como a iluminação e a ampliação ajudam a observar o interior do dente.', 9355, 'Endodontia microscópica'],
        'contact' => ['/contato', 'Contato e localização da Clínica Value', 'Encontre o consultório do Dr. Breno Pimentel no Centro de Teófilo Otoni. Copie o endereço, abra a rota no mapa e veja como confirmar uma consulta.', 9540, 'Como chegar'],
    ];

    public function origin(): ?string
    {
        $url = (string) config('app.url');
        if (! filter_var($url, FILTER_VALIDATE_URL) ||
            ! preg_match('~^https?://[a-z0-9.-]+(?::[0-9]+)?/?$~iD', $url)) {
            return null;
        }

        return strtolower(rtrim($url, '/'));
    }

    public function validProductionOrigin(): bool
    {
        $origin = $this->origin() ?? '';
        $host = (string) parse_url($origin, PHP_URL_HOST);

        return $origin === 'https://'.$host
            && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            && preg_match('/\.[a-z]{2,}$/D', $host)
            && ! preg_match('/\.(localhost|local|internal|invalid|lan|home)$/D', $host);
    }

    public function approved(): bool
    {
        return app()->environment('production') && config('clinic.indexable') === true && $this->validProductionOrigin();
    }

    public function indexable(Request $request): bool
    {
        return $this->approved() && $request->getSchemeAndHttpHost() === $this->origin();
    }

    public function shouldRedirect(Request $request, string $path): bool
    {
        if (! $this->approved()) {
            return false;
        }
        $host = $request->getHost();
        if ($host !== parse_url($this->origin(), PHP_URL_HOST)) {
            return in_array($host, config('clinic.redirect_hosts'), true);
        }
        // A forwarded scheme from an untrusted proxy must not cause a redirect loop.
        if (! $request->isSecure()) {
            return ! $request->headers->has('X-Forwarded-Proto');
        }

        return $request->getPathInfo() !== $path;
    }

    public function graph(string $base, string $page, array $clinic): array
    {
        [$path,$title,$description,,$label] = self::PAGES[$page];
        $url = $base.$path;
        $person = $base.'/#breno';
        $office = $base.'/#value';
        $site = $base.'/#website';
        $nodes = [
            ['@type' => 'Person', '@id' => $person, 'name' => $clinic['name'], 'identifier' => $clinic['cro'], 'jobTitle' => 'Cirurgião-dentista', 'sameAs' => $clinic['instagram'], 'worksFor' => ['@id' => $office]],
            ['@type' => 'Dentist', '@id' => $office, 'name' => $clinic['office'], 'address' => ['@type' => 'PostalAddress', ...$clinic['address']], 'sameAs' => $clinic['office_social']],
            ['@type' => 'WebSite', '@id' => $site, 'url' => $base.'/', 'name' => $clinic['name'], 'inLanguage' => 'pt-BR', 'about' => ['@id' => $person]],
            ['@type' => 'WebPage', '@id' => $url.'#webpage', 'url' => $url, 'name' => $title.' | '.$clinic['name'], 'description' => $description, 'inLanguage' => 'pt-BR', 'isPartOf' => ['@id' => $site], 'about' => ['@id' => $page === 'contact' ? $office : $person]],
        ];
        if ($page !== 'home') {
            $nodes[3]['breadcrumb'] = ['@id' => $url.'#breadcrumb'];
            $nodes[] = ['@type' => 'BreadcrumbList', '@id' => $url.'#breadcrumb', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $base.'/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => $url],
            ]];
        }

        return ['@context' => 'https://schema.org', '@graph' => $nodes];
    }
}
