<?php

namespace App\Providers;

use App\Models\Destana;
use App\Models\Spab;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
        Carbon::setLocale('id');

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

        // Data statistik untuk section publik
        View::composer('public.sections.statistics', function ($view) {
            $view->with(IncidentStatsService::ringkasan());

            $view->with([
                'totalDestana' => Destana::count(),
                'totalSpab'    => Spab::count(),
            ]);
        });
    }
}