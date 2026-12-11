<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function asSpa(): static
    {
        return $this->withHeaders([
            'Origin' => 'http://localhost:9000',
            'Referer' => 'http://localhost:9000',
        ]);
    }
}
