<?php

namespace Tests;

use App\Support\CalendarioNido;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        CalendarioNido::svuotaCacheChiusure();
    }
}
