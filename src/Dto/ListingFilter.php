<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ListingFilter
{
    public function __construct(
        #[Assert\Length(max: 80)]
        public ?string $city = null,
        #[Assert\Range(min: 1, max: 20)]
        public ?int $rooms = null,
        #[Assert\PositiveOrZero]
        public ?int $minPrice = null,
        #[Assert\PositiveOrZero]
        public ?int $maxPrice = null,
        #[Assert\Choice(choices: ['newest', 'price_asc', 'price_desc'])]
        public string $sort = 'newest',
        #[Assert\Range(min: 1, max: 1000)]
        public int $page = 1,
        #[Assert\Range(min: 1, max: 50)]
        public int $perPage = 20,
    ) {
    }

    public function cacheKey(): string
    {
        return 'search_'.hash('xxh128', serialize(get_object_vars($this)));
    }
}
