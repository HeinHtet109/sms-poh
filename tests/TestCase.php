<?php

namespace SmsPoh\LaravelNotification\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SmsPoh\LaravelNotification\SmsPohServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [SmsPohServiceProvider::class];
    }
}
