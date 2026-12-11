<?php

declare(strict_types=1);

namespace App\EventDispatcher\ListenerResolver;

use App\EventDispatcher\EventListenerInterface;

final class InstantiatingResolver implements ListenerResolverInterface
{
    public function resolve(string $className): EventListenerInterface
    {
        if (!class_exists($className)) {
            throw new \InvalidArgumentException(sprintf('Class "%s" does not exist.', $className));
        }

        if (!is_a($className, EventListenerInterface::class, true)) {
            throw new \InvalidArgumentException(sprintf(
                'Class "%s" does not implement "%s".',
                $className,
                EventListenerInterface::class,
            ));
        }

        return new $className();
    }
}
