<?php

namespace App;

use App\EventDispatcher\Attribute\EventListener;
use App\EventDispatcher\Event;
use App\EventDispatcher\EventListenerInterface;

class SuperEventListener implements EventListenerInterface
{
    #[EventListener(eventName: 'bar', priority: 100)]
    public function handle(object $event): void
    {
        $event->super = '963';

        if ($event instanceof Event) {
            $event->stopPropagation();
        }
    }

    #[EventListener(eventName: 'support')]
    public function supports(object $event): void
    {
        $event->support = '741';
    }
}
