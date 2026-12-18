<?php

namespace App\Providers;

use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Support\ServiceProvider;

class SakiraRecoveryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app['router']->pushMiddlewareToGroup('web', AuthenticateSession::class);
    }
}
