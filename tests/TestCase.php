<?php

namespace shweshi\LaravelUnsplashWrapper\Tests;

use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            \shweshi\LaravelUnsplashWrapper\Providers\UnsplashServiceProvider::class,
            \shweshi\LaravelUnsplashWrapper\Providers\UnsplashUsersServiceProvider::class,
            \shweshi\LaravelUnsplashWrapper\Providers\UnsplashPhotosServiceProvider::class,
            \shweshi\LaravelUnsplashWrapper\Providers\UnsplashCollectionsServiceProvider::class,
            \shweshi\LaravelUnsplashWrapper\Providers\UnsplashSearchServiceProvider::class,
        ];
    }
}