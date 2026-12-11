<?php

declare(strict_types=1);

namespace App\EventDispatcher;

/**
 * Don't use it, it is not relevant. Its purpose is only to have example for Spl
 */
class SplEventDispatcher implements EventDispatcherInterface
{
    public function addListener(string $eventName, callable|EventListenerInterface|string $listener, int $priority = 0): void
    {
        // TODO: Implement addListener() method.
    }

    public function dispatch(object $event, ?string $eventName = null): object
    {
        // TODO: Implement dispatch() method.
    }

    public function addListenersFrom(object $listener): void
    {
        // TODO: Implement addListenersFrom() method.
    }
}
