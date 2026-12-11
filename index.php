<?php

use App\EventDispatcher\Event;
use App\EventDispatcher\AuditingEventDispatcher;
use App\EventDispatcher\EventDispatcher;
use App\LazyResolvedExampleListener;
use App\Logger\EchoLogger;
use App\Logger\FileLogger;
use App\SuperEventListener;

require_once __DIR__ . '/vendor/autoload.php';

$logger = new FileLogger(__DIR__ . '/log');
//$logger = new EchoLogger();
$dispatcher = new AuditingEventDispatcher(new EventDispatcher(), $logger);

$func = function (object $event): void {
    $event->foo = 42;
};

$dispatcher->addListener('foo', $func);

$dispatcher->addListener('bar', function (object $event): void {
    $event->super = 777;
}, 10);

$dispatcher->addListener('bar', new SuperEventListener());

$dispatcher->addListenersFrom(new SuperEventListener());

$event = $dispatcher->dispatch(new Event(), 'bar');
$event = $dispatcher->dispatch(new Event(), 'support');

var_dump($event);

$dispatcher->addListener('lazy', LazyResolvedExampleListener::class);
$event = $dispatcher->dispatch(new Event(), 'lazy');
