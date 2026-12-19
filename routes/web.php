<?php

use Illuminate\Support\Facades\Route;

$pages = [
    '/' => ['home', 'Tratamento de canal em Teófilo Otoni', 'Solicite uma avaliação com o Dr. Breno Pimentel na Clínica Value, no Centro de Teófilo Otoni. Conheça a endodontia microscópica.', 9364],
    '/tratamento-de-canal' => ['canal', 'Tratamento de canal e primeira avaliação', 'Entenda o que levar à avaliação e conheça as etapas do tratamento de canal em Teófilo Otoni.', 9373],
    '/endodontia-microscopica' => ['micro', 'Endodontia microscópica em Teófilo Otoni', 'Veja como o Dr. Breno usa iluminação e ampliação para observar o interior do dente durante o tratamento de canal.', 9355],
    '/contato' => ['contact', 'Contato e localização da Clínica Value', 'Como chegar à Clínica Value no Centro de Teófilo Otoni e solicitar um horário com o Dr. Breno Pimentel.', 9540],
];
$base = rtrim(config('app.url'), '/');
foreach ($pages as $path => [$page,$title,$description,$image]) {
    Route::get($path, function () use ($base, $path, $page, $title, $description, $image) {
        config(['clinic.valid' => preg_match('/^\+?(?:55[1-9]{2}(?:9\d{8}|[2-5]\d{7})|(?!55)[1-9]\d{7,14})$/D', (string) config('clinic.phone'))]);
        $clinic = config('clinic');
        $canonical = $base.$path;
        $index = app()->environment('production') && $clinic['indexable'] === true;
        $booking = $clinic['booking'];
        if (! filter_var($booking, FILTER_VALIDATE_URL) || parse_url($booking, PHP_URL_SCHEME) !== 'https' || parse_url($booking, PHP_URL_USER) !== null) {
            $booking = null;
        }
        $directions = 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($clinic['address']);

        return view('site', compact('base', 'canonical', 'index', 'page', 'title', 'description', 'image', 'clinic', 'booking', 'directions'));
    })->name($page);
}
Route::get('/robots.txt', fn () => response("User-agent: *\nAllow: /\nSitemap: {$base}/sitemap.xml\n", 200, ['Content-Type' => 'text/plain']));
Route::get('/sitemap.xml', function () use ($pages, $base) {
    $xml = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (array_keys($pages) as $path) {
        $xml .= '<url><loc>'.e($base.$path).'</loc></url>';
    }

    return response($xml.'</urlset>',200,['Content-Type' => 'application/xml']);
});
