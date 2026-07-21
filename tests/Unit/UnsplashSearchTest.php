<?php

namespace shweshi\LaravelUnsplashWrapper\Tests\Unit;

use shweshi\LaravelUnsplashWrapper\UnsplashSearch;
use shweshi\LaravelUnsplashWrapper\Tests\TestCase;

class UnsplashSearchTest extends TestCase
{
    /** @test */
    public function it_can_be_instantiated()
    {
        $search = new UnsplashSearch();
        $this->assertInstanceOf(UnsplashSearch::class, $search);
    }
}