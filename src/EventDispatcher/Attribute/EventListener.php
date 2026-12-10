<?php

declare(strict_types=1);

namespace App\EventDispatcher\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
readonly class EventListener
{
    public function __construct(
        public string $eventName,
        public int $priority = 0,
    ) {
    }
}
