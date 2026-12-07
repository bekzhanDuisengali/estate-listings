<?php

namespace App\Tests\Unit;

use App\Dto\ListingFilter;
use PHPUnit\Framework\TestCase;

class ListingFilterTest extends TestCase
{
    public function testSameFiltersShareCacheKey(): void
    {
        self::assertSame(
            (new ListingFilter(city: 'Алматы', rooms: 2))->cacheKey(),
            (new ListingFilter(city: 'Алматы', rooms: 2))->cacheKey(),
        );
    }

    public function testPageChangesCacheKey(): void
    {
        self::assertNotSame(
            (new ListingFilter(page: 1))->cacheKey(),
            (new ListingFilter(page: 2))->cacheKey(),
        );
    }
}
