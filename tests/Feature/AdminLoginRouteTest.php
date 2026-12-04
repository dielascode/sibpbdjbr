<?php

namespace Tests\Feature;

use App\Http\Controllers\AuthLoginController;
use App\Http\Middleware\CheckRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminLoginRouteTest extends TestCase
{
    public function test_login_page_renders_login_form(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee(route('login.process'), false);
    }

    public function test_alternate_admin_login_url_renders_login_form(): void
    {
        $response = $this->get('/lhojinbosq');

        $response->assertOk();
        $response->assertSee(route('login.process'), false);
    }

    #[DataProvider('loginDestinations')]
    public function test_admin_login_redirects_to_role_dashboard(string $role, string $dashboardRoute): void
    {
        $user = new User(['role' => $role]);
        $request = Request::create('/login', 'POST', [
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $request->setLaravelSession(app('session')->driver());
        $request->setUserResolver(static fn (): User => $user);

        Auth::shouldReceive('attempt')->once()->andReturn(true);

        $response = app(AuthLoginController::class)->login($request);

        $this->assertSame(route($dashboardRoute), $response->getTargetUrl());
    }

    public static function loginDestinations(): array
    {
        return [
            'super admin' => ['super_admin', 'admin.dashboard'],
            'admin prabencana' => ['admin_praben', 'prabencana.index'],
            'kepala prabencana' => ['kepala_prabencana', 'prabencana.index'],
            'admin gudang' => ['admin_gudang', 'logistic.dashboard'],
            'admin logistik' => ['admin_logistik', 'logistic.dashboard'],
            'kepala logistik' => ['kepala_logistik', 'logistic.dashboard'],
            'admin pusdalop' => ['admin_pusdalop', 'incident_reports.index'],
            'kepala pusdalop' => ['kepala_pusdalop', 'incident_reports.index'],
        ];
    }

    public function test_admin_gudang_is_redirected_to_logistic_dashboard(): void
    {
        $user = new User(['role' => 'admin_gudang']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertRedirect(route('logistic.dashboard'));
    }

    public function test_admin_gudang_is_authorized_for_logistic_dashboard_route(): void
    {
        $route = Route::getRoutes()->getByName('logistic.dashboard');
        $middleware = collect($route->gatherMiddleware())
            ->first(fn (string $middleware): bool => str_starts_with($middleware, 'role:'));
        $roles = explode(',', substr($middleware, strlen('role:')));
        $request = Request::create(route('logistic.dashboard'));
        $request->setRouteResolver(static fn () => $route);
        $request->setUserResolver(static fn (): User => new User(['role' => 'admin_gudang']));

        $response = app(CheckRole::class)->handle(
            $request,
            static fn () => response('authorized'),
            ...$roles,
        );

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('authorized', $response->getContent());
    }
}
