<?php

namespace App\Tests\Api;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ListingApiTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        static::getContainer()->get(Connection::class)->executeStatement('TRUNCATE TABLE listing');
        static::getContainer()->get('listings.cache')->clear();
    }

    public function testCreateAndShow(): void
    {
        $id = $this->createListing()['id'];
        self::assertResponseStatusCodeSame(201);

        $this->client->request('GET', "/api/listings/$id");
        self::assertResponseIsSuccessful();
        self::assertSame('Алматы', $this->json()['city']);
    }

    public function testSearchFiltersByCityAndPrice(): void
    {
        $this->createListing(['city' => 'Алматы', 'price' => 30_000_000]);
        $this->createListing(['city' => 'Алматы', 'price' => 90_000_000]);
        $this->createListing(['city' => 'Астана', 'price' => 30_000_000]);

        $this->client->request('GET', '/api/listings', ['city' => 'Алматы', 'maxPrice' => 50_000_000]);

        self::assertResponseIsSuccessful();
        self::assertSame(1, $this->json()['total']);
    }

    public function testNewListingInvalidatesCachedSearch(): void
    {
        $this->client->request('GET', '/api/listings');
        self::assertSame(0, $this->json()['total']);

        $this->createListing();

        $this->client->request('GET', '/api/listings');
        self::assertSame(1, $this->json()['total']);
    }

    public function testInvalidPayloadIsRejected(): void
    {
        $this->createListing(['price' => -1]);

        self::assertResponseStatusCodeSame(422);
    }

    public function testInvalidFilterIsRejected(): void
    {
        $this->client->request('GET', '/api/listings', ['perPage' => 1000]);

        self::assertResponseStatusCodeSame(422);
    }

    public function testUnknownListingReturns404(): void
    {
        $this->client->request('GET', '/api/listings/999');

        self::assertResponseStatusCodeSame(404);
    }

    private function createListing(array $override = []): array
    {
        $this->client->jsonRequest('POST', '/api/listings', $override + [
            'title' => '2-комнатная квартира',
            'description' => 'Рядом с метро',
            'city' => 'Алматы',
            'rooms' => 2,
            'area' => 56.5,
            'price' => 42_000_000,
        ]);

        return $this->json();
    }

    private function json(): array
    {
        return json_decode($this->client->getResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR);
    }
}
