<?php

use App\EventDispatcher\EventDispatcher;
use App\SuperEventListener;

require_once __DIR__ . '/vendor/autoload.php';

$dispatcher = new EventDispatcher();

$func = function (object $event): void {
    $event->foo = 42;
};

$dispatcher->addListener('foo', $func);

$dispatcher->addListener('bar', function (object $event): void {
    $event->super = 777;
}, 10);

//$dispatcher->addListener('bar', new SuperEventListener());

$dispatcher->addListenersFrom(new SuperEventListener());

$event = $dispatcher->dispatch(new class{}, 'bar');
//$event = $dispatcher->dispatch(new class {}, 'support');

var_dump($event);
