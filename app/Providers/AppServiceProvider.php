<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(base_path('routes/sakira-ikk-support.php'));
        $this->loadRoutesFrom(base_path('routes/sakira-ikk-kumulatif-settings.php'));
        app('router')->pushMiddlewareToGroup('web', \App\Http\Middleware\AdminOnlyKinerjaChanges::class);
        app('router')->pushMiddlewareToGroup('web', \App\Http\Middleware\TeamAccountAccess::class);
        app('router')->pushMiddlewareToGroup('web', \App\Http\Middleware\SakiraHoverMotion::class);

        Gate::define('manage-kinerja', fn (User $user): bool => $user->is_admin === true);

        if (request()->getHost() === 'badness-paced-parmesan.ngrok-free.dev') {
            URL::forceScheme('https');
        }
    }
}