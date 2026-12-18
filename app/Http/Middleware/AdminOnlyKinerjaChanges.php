<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class AdminOnlyKinerjaChanges
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $controller = $route ? $route->getActionName() : '';
        // Login, logout, and personal password/verification flows remain available.
        $accountAction = str_starts_with($controller, 'App\\Http\\Controllers\\Auth\\');
        $changesData = ! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true);
        $editorPage = $route && preg_match('/\.(create|edit)$/', (string) $route->getName());
        $teamVerificationAction = $route
            && str_starts_with((string) $route->getName(), 'monev.ikk-verval.')
            && $request->user()
            && method_exists($request->user(), 'isTeamAccount')
            && $request->user()->isTeamAccount();

        if (! $accountAction && ! $teamVerificationAction && ($changesData || $editorPage)) {
            Gate::authorize('manage-kinerja');
        }

        $response = $next($request);
        if (! Gate::allows('manage-kinerja') && ! $accountAction && ! $teamVerificationAction
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            && method_exists($response, 'getContent') && ! $request->isMethod('HEAD')) {
            $html = $response->getContent();
            if (is_string($html) && str_contains($html, '</body>')) {
                $script = '<script src="'.e(asset('js/sakira-viewer-readonly.js')).'?v=20261014-1559" defer></script>';
                $response->setContent(str_replace('</body>', $script.'</body>', $html));
            }
        }
        return $response;
    }
}
