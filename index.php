<?php

use App\EventDispatcher;
use App\SuperEventListener;

require_once __DIR__ . '/vendor/autoload.php';

$dispatcher = new EventDispatcher();

$func = function (object $event): void {
    $event->foo = 42;
};

$dispatcher->addListener('foo', $func);

$dispatcher->addListener('bar', function (object $event): void {
    $event->bar = 777;
});

$dispatcher->addListener('bar', new SuperEventListener());

$event = $dispatcher->dispatch(new class {}, 'bar');

var_dump($event);
