<?php

declare(strict_types=1);

namespace App\EventDispatcher\ListenerResolver;

use App\EventDispatcher\EventListenerInterface;
use Psr\Container\ContainerInterface;

final readonly class ContainerResolver implements ListenerResolverInterface
{
    public function __construct(
        private ContainerInterface $container,
    ) {
    }

    public function resolve(string $className): EventListenerInterface
    {
        if (!$this->container->has($className)) {
            throw new \InvalidArgumentException(sprintf('Class "%s" does not have service.', $className));
        }

        $service = $this->container->get($className);

        if (!($service instanceof EventListenerInterface)) {
            throw new \LogicException(sprintf(
                'Service "%s" does not implement %s',
                $className,
                EventListenerInterface::class,
            ));
        }

        return $service;
    }
}
