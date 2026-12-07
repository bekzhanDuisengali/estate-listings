<?php

namespace App\Command;

use App\Entity\Listing;
use App\Service\ListingSearch;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:seed', description: 'Fill the database with random listings')]
class SeedCommand
{
    private const CITIES = ['Алматы', 'Астана', 'Шымкент', 'Караганда'];

    public function __construct(private EntityManagerInterface $em, private ListingSearch $search)
    {
    }

    public function __invoke(SymfonyStyle $io, #[Option] int $count = 500): int
    {
        for ($i = 1; $i <= $count; ++$i) {
            $rooms = random_int(1, 5);
            $area = $rooms * random_int(18, 30);
            $city = self::CITIES[array_rand(self::CITIES)];

            $this->em->persist(new Listing(
                "$rooms-комнатная квартира, $area м²",
                'Тестовое объявление',
                $city,
                $rooms,
                $area,
                $area * random_int(350, 900) * 1000,
            ));

            if (0 === $i % 100) {
                $this->em->flush();
                $this->em->clear();
            }
        }
        $this->em->flush();
        $this->search->invalidate();
        $io->success("Created $count listings");

        return Command::SUCCESS;
    }
}
