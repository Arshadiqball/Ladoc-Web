<?php

namespace App\Providers;

use App\Http\ViewComposers\FooterComposer;
use App\Services\NodeApiService;
use App\Services\ContactInfoService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ContactInfoService::class, function ($app) {
            return new ContactInfoService(app(NodeApiService::class));
        });

        View::composer('*', FooterComposer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
