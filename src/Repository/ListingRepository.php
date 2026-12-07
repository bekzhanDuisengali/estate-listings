<?php

namespace App\Repository;

use App\Dto\ListingFilter;
use App\Entity\Listing;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Listing> */
class ListingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Listing::class);
    }

    /** @return array{items: list<array<string, mixed>>, total: int} */
    public function search(ListingFilter $filter): array
    {
        $qb = $this->createQueryBuilder('l');

        if (null !== $filter->city) {
            $qb->andWhere('l.city = :city')->setParameter('city', $filter->city);
        }
        if (null !== $filter->rooms) {
            $qb->andWhere('l.rooms = :rooms')->setParameter('rooms', $filter->rooms);
        }
        if (null !== $filter->minPrice) {
            $qb->andWhere('l.price >= :minPrice')->setParameter('minPrice', $filter->minPrice);
        }
        if (null !== $filter->maxPrice) {
            $qb->andWhere('l.price <= :maxPrice')->setParameter('maxPrice', $filter->maxPrice);
        }

        match ($filter->sort) {
            'price_asc' => $qb->orderBy('l.price', 'ASC'),
            'price_desc' => $qb->orderBy('l.price', 'DESC'),
            default => $qb->orderBy('l.createdAt', 'DESC'),
        };
        // Stable order between pages when values are equal
        $qb->addOrderBy('l.id', 'DESC')
            ->setFirstResult(($filter->page - 1) * $filter->perPage)
            ->setMaxResults($filter->perPage);

        $paginator = new Paginator($qb, fetchJoinCollection: false);
        $items = [];
        foreach ($paginator as $listing) {
            $items[] = $listing->toArray();
        }

        return ['items' => $items, 'total' => \count($paginator)];
    }
}
