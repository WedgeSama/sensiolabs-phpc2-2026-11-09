<?php

declare(strict_types=1);

namespace App;

use App\EventDispatcher\EventListenerInterface;

final class LazyResolvedExampleListener implements EventListenerInterface
{
    public function handle(object $event): void
    {
        echo "Lazy Resolved Example Listener\n";
    }
}
