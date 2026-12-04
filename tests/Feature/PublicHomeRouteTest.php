<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Tests\TestCase;

class PublicHomeRouteTest extends TestCase
{
    public function test_root_route_renders_public_homepage(): void
    {
        $route = app('router')->getRoutes()->match(Request::create('/'));
        $view = app()->call($route->getAction('uses'));

        $this->assertSame('public.home', $route->getName());
        $this->assertInstanceOf(View::class, $view);
        $this->assertSame('public.home', $view->name());
    }

    public function test_beranda_route_redirects_to_public_homepage(): void
    {
        $response = $this->get('/beranda');

        $response->assertRedirect(route('public.home'));
    }
}
