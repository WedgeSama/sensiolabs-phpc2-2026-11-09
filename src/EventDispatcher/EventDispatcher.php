<?php

namespace App\EventDispatcher;

use App\EventDispatcher\Attribute\EventListener;
use ReflectionClass;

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

    public function addListenersFrom(object $listener): void
    {
        $reflection = new ReflectionClass($listener);

        foreach ($reflection->getMethods() as $method) {
            $attrs = $method->getAttributes(EventListener::class);

            if (count($attrs) === 0) {
                continue;
            }

            if (!$method->isPublic()) {
                continue;
            }

            foreach ($attrs as $attr) {
                // new EventListener('bar')
                $instance = $attr->newInstance();

//                $this->addListener($instance->eventName, [$listener, $method->getName()]);
                $this->addListener($instance->eventName, $method->getClosure($listener));
            }
        }
    }
}
