<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class RestrictKinerjaChanges
{
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        $controller = $route?->getAction('controller') ?? '';
        $accountAction = str_starts_with($controller, 'App\\Http\\Controllers\\Auth\\')
            || str_starts_with($controller, 'App\\Http\\Controllers\\ProfileController@');

        $user = $request->user();
        $teamIkkAction = $user
            && method_exists($user, 'isTeamAccount')
            && $user->isTeamAccount()
            && str_starts_with((string) $route?->getName(), 'monev.ikk-verval.')
            && in_array($route?->getName(), [
                'monev.ikk-verval.upload',
                'monev.ikk-verval.delete',
                'monev.ikk-verval.validate',
            ], true);

        if (! $accountAction && ! $teamIkkAction) {
            $editingPage = in_array($route?->getActionMethod(), ['create', 'edit'], true)
                || $route?->named('*.create', '*.edit');

            if (! $request->isMethodSafe() || $editingPage) {
                Gate::authorize('manage-kinerja');
            }
        }

        return $next($request);
    }
}
