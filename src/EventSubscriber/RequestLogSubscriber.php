<?php

namespace App\EventSubscriber;

use App\Service\Metrics;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\TerminateEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/** One structured log line and one counter per request, written after the response is sent. */
class RequestLogSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger, private Metrics $metrics)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::TERMINATE => 'onTerminate'];
    }

    public function onTerminate(TerminateEvent $event): void
    {
        $request = $event->getRequest();
        $status = $event->getResponse()->getStatusCode();
        $startedAt = (float) $request->server->get('REQUEST_TIME_FLOAT');

        $this->logger->info('request', [
            'method' => $request->getMethod(),
            'path' => $request->getPathInfo(),
            'status' => $status,
            'duration_ms' => round((microtime(true) - $startedAt) * 1000, 1),
        ]);
        $this->metrics->increment(sprintf('http_requests_total{status="%d"}', $status));
    }
}
