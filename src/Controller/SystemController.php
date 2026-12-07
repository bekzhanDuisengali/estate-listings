<?php

namespace App\Controller;

use App\Service\Metrics;
use Doctrine\DBAL\Connection;
use Predis\Client;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SystemController
{
    #[Route('/health', methods: ['GET'])]
    public function health(Connection $db, Client $redis): JsonResponse
    {
        $checks = [];
        foreach (['mysql' => fn () => $db->executeQuery('SELECT 1'), 'redis' => fn () => $redis->ping()] as $name => $check) {
            try {
                $check();
                $checks[$name] = 'ok';
            } catch (\Throwable) {
                $checks[$name] = 'fail';
            }
        }

        return new JsonResponse($checks, \in_array('fail', $checks, true) ? 503 : 200);
    }

    #[Route('/metrics', methods: ['GET'])]
    public function metrics(Metrics $metrics): Response
    {
        return new Response($metrics->render(), 200, ['Content-Type' => 'text/plain; version=0.0.4']);
    }
}
