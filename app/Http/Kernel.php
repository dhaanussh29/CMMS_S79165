<?php

namespace App\Http;

use App\Http\Middleware\ConvertEmptyStringsToNull;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SubstituteBindings;
use App\Http\Middleware\TrimStrings;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\AuthenticateWithBasicPassword;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode;
use Illuminate\Routing\Middleware\SetCacheHeaders;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Routing\Middleware\ValidateSignature;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware.
     *
     * These middleware are run every web request.
     *
     * @var array
     */
    protected $middleware = [
        SubstituteBindings::class,
        TrimStrings::class,
        ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route-specific middleware.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => Authenticate::class,
        'auth.basic' => AuthenticateWithBasicPassword::class,
        'cache.headers' => SetCacheHeaders::class,
        'can' => Authorize::class,
        'guest' => CheckForMaintenanceMode::class,
        'role' => RoleMiddleware::class,
        'throttle' => ThrottleRequests::class,
        'signed' => ValidateSignature::class,
    ];
}
