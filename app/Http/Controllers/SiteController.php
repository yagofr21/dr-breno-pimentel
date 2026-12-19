<?php

namespace App\Http\Controllers;

use App\Support\SiteSeo;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiteController extends Controller
{
    public function __invoke(Request $request, SiteSeo $seo): Response
    {
        $page = $request->route()->getName();
        $path = '/'.ltrim($request->route()->uri(), '/');
        $base = $seo->origin();
        if ($seo->shouldRedirect($request, $path)) {
            $query = $request->getQueryString();

            return redirect()->away($base.$path.($query ? '?'.$query : ''), 301);
        }

        $index = $seo->indexable($request);
        if ($page === 'robots') {
            $body = "User-agent: *\nAllow: /\n";
            if ($index) {
                $body .= "Sitemap: {$base}/sitemap.xml\n";
            }

            return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
        }
        if ($page === 'sitemap') {
            $xml = new \SimpleXMLElement('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>');
            if ($index) {
                foreach (SiteSeo::PAGES as [$location]) {
                    $xml->addChild('url')->addChild('loc', $base.$location);
                }
            }

            return response($xml->asXML(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
        }

        [, $title,$description,$image,$label] = SiteSeo::PAGES[$page];
        $clinic = config('clinic');
        $address = implode(', ', array_intersect_key($clinic['address'], array_flip(['streetAddress', 'addressLocality', 'addressRegion'])));
        $directions = 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($address);
        $booking = $clinic['booking'];
        if (! filter_var($booking, FILTER_VALIDATE_URL) || parse_url($booking, PHP_URL_SCHEME) !== 'https' || parse_url($booking, PHP_URL_USER) !== null) {
            $booking = null;
        }
        $demo = ! preg_match('/^\+?(?:55[1-9]{2}(?:9\d{8}|[2-5]\d{7})|(?!55)[1-9]\d{7,14})$/D', (string) $clinic['phone']);
        $canonical = $base ? $base.$path : null;
        $schema = $base ? $seo->graph($base, $page, $clinic) : null;

        return response()->view('site', compact('page', 'title', 'description', 'image', 'label', 'clinic', 'address', 'directions', 'booking', 'demo', 'base', 'canonical', 'schema', 'index'));
    }
}
