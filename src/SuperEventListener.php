<?php

namespace App;

class SuperEventListener implements EventListenerInterface
{
    public function handle(object $event): void
    {
        $event->super = '963';
    }
}
