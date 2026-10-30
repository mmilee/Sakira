<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SakiraHoverMotion
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->isMethod('HEAD') || !method_exists($response, 'getContent')
            || !str_contains(strtolower((string) $response->headers->get('Content-Type')), 'text/html')
            || $response->headers->has('Content-Disposition')) {
            return $response;
        }
        $html = $response->getContent();
        if (!is_string($html) || !str_contains($html, '</body>')
            || str_contains($html, 'id="sakira-hover-motion"')) {
            return $response;
        }
        $assets = '<link id="sakira-hover-motion" rel="stylesheet" href="'.e(asset('css/sakira-hover-motion.css')).'?v=20261023-soft-2">'
            .'<script defer src="'.e(asset('js/sakira-hover-motion.js')).'?v=20261023-soft-2"></script>'
            .'<link id="sakira-transport-assets" rel="stylesheet" href="'.e(asset('css/sakira-transport.css')).'?v=20261023-footer-6">'
            .'<script defer src="'.e(asset('js/sakira-transport.js')).'?v=20261023-footer-6" data-ship="'.e(asset('images/sakira-cargo.webp')).'" data-plane="'.e(asset('images/sakira-airplane.webp')).'"></script>';
        $response->setContent(str_replace('</body>', $assets.'</body>', $html));
        return $response;
    }
}
