<?php

namespace App;

class EventDispatcher
{
    private array $listeners = [];

    public function addListener(string $eventName, EventListenerInterface|callable $listener): void
    {
        $this->listeners[$eventName][] = $listener;
    }

    public function dispatch(object $event, ?string $eventName = null): object
    {
//        $eventName = $eventName ?? $event::class;
        $eventName ??= $event::class;

        foreach ($this->listeners[$eventName] ?? [] as $listener) {
            if ($listener instanceof EventListenerInterface) {
                $listener->handle($event);
            } else {
                $listener($event);
            }

//            $listener instanceof EventListenerInterface ? $listener->handle($event) : $listener($event);
        }

        return $event;
    }
}
