<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Kejadian dari tes tidak boleh tercampur dengan catatan keamanan yang asli.
        config(['logging.channels.security' => config('logging.channels.null')]);
    }
}
