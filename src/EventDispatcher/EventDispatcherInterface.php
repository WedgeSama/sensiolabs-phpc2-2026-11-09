<?php

declare(strict_types=1);

namespace App\EventDispatcher;

interface EventDispatcherInterface
{
    public function addListener(string $eventName, EventListenerInterface|callable|string $listener, int $priority = 0): void;

    public function dispatch(object $event, ?string $eventName = null): object;

    public function addListenersFrom(object $listener): void;
}
