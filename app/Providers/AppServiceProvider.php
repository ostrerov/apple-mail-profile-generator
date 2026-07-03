<?php

namespace App\Providers;

use App\Support\MailServer;
use App\Support\MailServerRegistry;
use Illuminate\Support\Facades\Route;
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
        Route::bind('server', function (string $value): MailServer {
            return app(MailServerRegistry::class)->find($value) ?? abort(404);
        });
    }
}
