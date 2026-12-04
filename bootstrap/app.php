<?php

/**
 * IT Solutions – proprietary software.
 *
 * Copyright (c) 2024–2026 ITSharpPRO (IT Pro Software Development) and Andrii Voznesenskyi.
 * All rights reserved. Use, copying or distribution without written permission is prohibited.
 * See LICENSE in the project root. Contact: info@itsharppro.com · https://itsharppro.com
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
