<?php

namespace App\Http\Controllers;

use App\Support\ContactChannels;
use App\Support\SiteSeo;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiteController extends Controller
{
    public function __invoke(Request $request, SiteSeo $seo, ContactChannels $channels): Response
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
        $canonical = $base ? $base.$path : null;
        $schema = $base ? $seo->graph($base, $page, $clinic) : null;

        return response()->view('site', compact('page', 'title', 'description', 'image', 'label', 'clinic', 'address', 'directions', 'channels', 'base', 'canonical', 'schema', 'index'));
    }
}
