<?php

declare(strict_types=1);

namespace App\EventDispatcher;

use App\Logger\LoggerInterface;

final class AuditingEventDispatcher implements EventDispatcherInterface
{
    private array $countListeners = [];

    public function __construct(
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function addListener(string $eventName, callable|EventListenerInterface|string $listener, int $priority = 0): void
    {
        $this->countListeners[$eventName] ??= 0;
        $this->countListeners[$eventName]++;
        $this->eventDispatcher->addListener($eventName, $listener, $priority);
    }

    public function dispatch(object $event, ?string $eventName = null): object
    {
        $this->logger->log(sprintf(
            'Event "%s" called, it has %d listener(s).',
            $eventName,
            $this->countListeners[$eventName] ?? 0,
        ));

        return $this->eventDispatcher->dispatch($event, $eventName);
    }

    public function addListenersFrom(object $listener): void
    {
        $this->eventDispatcher->addListenersFrom($listener);
    }
}
