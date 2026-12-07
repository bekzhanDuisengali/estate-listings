<?php

namespace App\Service;

use App\Dto\ListingFilter;
use App\Repository\ListingRepository;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

class ListingSearch
{
    private const TAG = 'listings';

    public function __construct(
        private ListingRepository $listings,
        #[Target('listings.cache')]
        private TagAwareCacheInterface $cache,
        private Metrics $metrics,
    ) {
    }

    /** @return array{items: list<array<string, mixed>>, total: int} */
    public function search(ListingFilter $filter): array
    {
        $hit = true;
        $result = $this->cache->get($filter->cacheKey(), function (ItemInterface $item) use ($filter, &$hit) {
            $hit = false;
            $item->tag(self::TAG);

            return $this->listings->search($filter);
        });
        $this->metrics->increment($hit ? 'search_cache_hits_total' : 'search_cache_misses_total');

        return $result;
    }

    public function invalidate(): void
    {
        $this->cache->invalidateTags([self::TAG]);
    }
}
