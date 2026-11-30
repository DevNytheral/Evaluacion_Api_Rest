<?php

namespace App\Http\Concerns;

use Illuminate\Routing\Controllers\Middleware;

trait AuthorizesWithPermissions
{
    abstract public static function permissions(): array;

    public static function middleware(): array
    {
        $grouped = [];

        foreach (static::permissions() as $method => $permission) {
            $grouped[$permission][] = $method;
        }

        $middlewares = [
            new Middleware('auth:api'),
        ];

        foreach ($grouped as $permission => $methods) {
            $middlewares[] = new Middleware("permission:{$permission}", only: $methods);
        }

        return $middlewares;
    }
}
