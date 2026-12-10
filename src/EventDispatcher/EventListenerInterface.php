<?php

namespace App\EventDispatcher;

interface EventListenerInterface
{
    public function handle(object $event): void;
}
