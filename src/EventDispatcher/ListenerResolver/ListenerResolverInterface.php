<?php

declare(strict_types=1);

namespace App\EventDispatcher\ListenerResolver;

use App\EventDispatcher\EventListenerInterface;

interface ListenerResolverInterface
{
    public function resolve(string $className): EventListenerInterface;
}
