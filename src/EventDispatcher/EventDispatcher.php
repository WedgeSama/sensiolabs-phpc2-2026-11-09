<?php

namespace App\EventDispatcher;

use App\EventDispatcher\Attribute\EventListener;
use App\EventDispatcher\ListenerResolver\InstantiatingResolver;
use App\EventDispatcher\ListenerResolver\ListenerResolverInterface;
use ReflectionClass;

final class EventDispatcher implements EventDispatcherInterface
{
    private array $listeners = [];

    public function __construct(
        private readonly ListenerResolverInterface $resolver = new InstantiatingResolver(),
    ) {
    }

    public function addListener(string $eventName, EventListenerInterface|callable|string $listener, int $priority = 0): void
    {
        $this->listeners[$eventName][$priority][] = $listener;
    }

    public function dispatch(object $event, ?string $eventName = null): object
    {
//        $eventName = $eventName ?? $event::class;
        $eventName ??= $event::class;

        if (empty($this->listeners[$eventName] ?? [])) {
            throw new \InvalidArgumentException(sprintf('There is no listener for the event "%s".', $eventName));
        }

        krsort($this->listeners[$eventName]);

        foreach ($this->listeners[$eventName] as $listeners) {
            foreach ($listeners as $listener) {
                if ($event instanceof Event && $event->isPropagationStopped()) {
                    break 2;
                }

                if (is_string($listener)) {
                    $listener = $this->resolver->resolve($listener);
                }

                if ($listener instanceof EventListenerInterface) {
                    $listener->handle($event);
                } else {
                    $listener($event);
                }

//                $listener instanceof EventListenerInterface ? $listener->handle($event) : $listener($event);
            }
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
                throw new \LogicException(sprintf(
                    'The listener\'s method "%s::%s" is not public.',
                    $listener::class,
                    $method->getName(),
                ));
            }

            foreach ($attrs as $attr) {
                // new EventListener('bar')
                $instance = $attr->newInstance();

                $this->addListener($instance->eventName, [$listener, $method->getName()], $instance->priority);
            }
        }
    }
}
