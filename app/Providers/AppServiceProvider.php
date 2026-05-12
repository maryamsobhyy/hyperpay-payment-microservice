<?php

namespace App\Providers;

use App\Modules\Payments\Interfaces\PaymentGatewayInterface;
use App\Modules\Payments\Services\HyperPayService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(PaymentGatewayInterface::class, HyperPayService::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
        Schema::defaultStringLength(191);
        $host = request()->root();

        if (str_ends_with($host, 'ido.sa') || str_ends_with($host, 'ldaan.com')) {
            \URL::forceScheme('https');
        }
    }
}
