<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Super admin = view only
        if ($user->role === 'super_admin') {
            $routeName = $request->route()?->getName() ?? '';
            $isExempt = str_starts_with($routeName, 'user.')
                || str_starts_with($routeName, 'tools.')
                || in_array($routeName, ['receipts.approve', 'receipts.reject'], true);

            $isWrite = ! $request->isMethodSafe();
            $isForm = str_ends_with($routeName, '.create')
                || str_ends_with($routeName, '.edit');

            if (! $isExempt && ($isWrite || $isForm)) {
                abort(403, 'Super admin hanya dapat melihat data.');
            }
        }

        return $next($request);
    }
}
