<?php

/**
 * IT Solutions – proprietary software.
 *
 * Copyright (c) 2024–2026 ITSharpPRO (IT Pro Software Development) and Andrii Voznesenskyi.
 * All rights reserved. Use, copying or distribution without written permission is prohibited.
 * See LICENSE in the project root. Contact: info@itsharppro.com · https://itsharppro.com
 */

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
