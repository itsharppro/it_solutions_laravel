<?php

/**
 * IT Solutions – proprietary software.
 *
 * Copyright (c) 2024–2026 ITSharpPRO (IT Pro Software Development) and Andrii Voznesenskyi.
 * All rights reserved. Use, copying or distribution without written permission is prohibited.
 * See LICENSE in the project root. Contact: info@itsharppro.com · https://itsharppro.com
 */

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/blog', function () {
    return view('pages.blog');
});

Route::get('/services', function () {
    return view('pages.service');
});

Route::get('/projects', function () {
    return view('pages.project');
});

Route::get('/team', function () {
    return view('pages.team');
});

Route::get('/testimonials', function () {
    return view('pages.testimonial');
});

Route::get('/404', function () {
    return view('pages.404');
});
