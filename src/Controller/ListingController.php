<?php

namespace App\Controller;

use App\Dto\CreateListingRequest;
use App\Dto\ListingFilter;
use App\Entity\Listing;
use App\Repository\ListingRepository;
use App\Service\ListingSearch;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/api/listings', format: 'json')]
class ListingController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(
        ListingSearch $search,
        #[MapQueryString(validationFailedStatusCode: 422)]
        ListingFilter $filter = new ListingFilter(),
    ): JsonResponse {
        return $this->json($search->search($filter) + ['page' => $filter->page, 'perPage' => $filter->perPage]);
    }

    #[Route('/{id}', methods: ['GET'], requirements: ['id' => Requirement::POSITIVE_INT])]
    public function show(int $id, ListingRepository $listings): JsonResponse
    {
        $listing = $listings->find($id) ?? throw $this->createNotFoundException('Listing not found');

        return $this->json($listing->toArray());
    }

    #[Route('', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] CreateListingRequest $request,
        EntityManagerInterface $em,
        ListingSearch $search,
    ): JsonResponse {
        $listing = new Listing(
            $request->title,
            $request->description,
            $request->city,
            $request->rooms,
            $request->area,
            $request->price,
        );
        $em->persist($listing);
        $em->flush();
        $search->invalidate();

        return $this->json($listing->toArray(), 201);
    }
}
