<?php

namespace App\Service;

use Predis\Client;
use Psr\Log\LoggerInterface;

/** Counters kept in Redis so that all PHP-FPM workers share them. */
class Metrics
{
    private const KEY = 'metrics';

    public function __construct(private Client $redis, private LoggerInterface $logger)
    {
    }

    public function increment(string $name): void
    {
        try {
            $this->redis->hincrby(self::KEY, $name, 1);
        } catch (\Throwable $e) {
            // Metrics must never break a request
            $this->logger->warning('Metrics unavailable', ['error' => $e->getMessage()]);
        }
    }

    public function render(): string
    {
        $lines = '';
        foreach ($this->redis->hgetall(self::KEY) as $name => $value) {
            $lines .= $name.' '.$value."\n";
        }

        return $lines;
    }
}
