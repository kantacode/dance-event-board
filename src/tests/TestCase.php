<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // npm run build をしていない環境（GitHub Actions など）でも画面のテストができるようにする
        $this->withoutVite();
    }
}
