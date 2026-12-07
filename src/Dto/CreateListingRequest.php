<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateListingRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 150)]
        public string $title,
        #[Assert\NotBlank]
        #[Assert\Length(max: 5000)]
        public string $description,
        #[Assert\NotBlank]
        #[Assert\Length(max: 80)]
        public string $city,
        #[Assert\Range(min: 1, max: 20)]
        public int $rooms,
        #[Assert\Range(min: 5, max: 10000)]
        public float $area,
        #[Assert\Positive]
        public int $price,
    ) {
    }
}
