<?php

namespace App\Http\Middleware;

use App\Http\Controllers\LocaleController;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session("locale", $request->cookie("locale", "id"));

        if (!array_key_exists($locale, LocaleController::SUPPORTED_LOCALES)) {
            $locale = "id";
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        if (!session()->has("dir")) {
            $dir = LocaleController::SUPPORTED_LOCALES[$locale]["dir"] ?? "ltr";
            session(["dir" => $dir]);
        }

        return $next($request);
    }
}