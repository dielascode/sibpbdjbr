<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;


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
    Blade::if('candetail', function ($report) {
    return auth()->check()
        && auth()->user()->role === 'admin_pusdalop'
        && $report->isApproved();
});

    Blade::if('canedit', function () {
        return auth()->check()
            && in_array(auth()->user()->role, [
                'admin_pusdalop',
                'admin_praben',
                'admin_logistik',
            ], true);
    });
}

}
