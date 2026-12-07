<?php

namespace App\Entity;

use App\Repository\ListingRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListingRepository::class)]
#[ORM\Index(name: 'idx_city_rooms_price', columns: ['city', 'rooms', 'price'])]
#[ORM\Index(name: 'idx_created_at', columns: ['created_at'])]
class Listing
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        #[ORM\Column(length: 150)]
        private string $title,
        #[ORM\Column(type: Types::TEXT)]
        private string $description,
        #[ORM\Column(length: 80)]
        private string $city,
        #[ORM\Column(type: Types::SMALLINT)]
        private int $rooms,
        #[ORM\Column]
        private float $area,
        /** Price in tenge */
        #[ORM\Column(type: Types::BIGINT)]
        private int $price,
    ) {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /** @return array<string, int|float|string|null> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'city' => $this->city,
            'rooms' => $this->rooms,
            'area' => $this->area,
            'price' => $this->price,
            'createdAt' => $this->createdAt->format(\DateTimeInterface::ATOM),
        ];
    }
}
