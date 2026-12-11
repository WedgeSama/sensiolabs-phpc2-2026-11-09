<?php

declare(strict_types=1);

namespace App\Tests\EventDispatcher;

use App\EventDispatcher\Event;
use App\EventDispatcher\EventDispatcher;
use App\EventDispatcher\EventListenerInterface;
use PHPUnit\Framework\TestCase;

class EventDispatcherTest extends TestCase
{
    private EventDispatcher $dispatcher;

    public function setUp(): void
    {
        $this->dispatcher = new EventDispatcher();
    }

    public function testDispatchWithRegisteredInterface(): void
    {
        $listener = $this->createMock(EventListenerInterface::class);

        $listener->expects($this->once())
            ->method('handle');

        $this->dispatcher->addListener('foo', $listener);
        $this->dispatcher->dispatch(new Event(), 'foo');
    }

    public function testPriority(): void
    {
        $high = $this->createStub(EventListenerInterface::class);
        $low = $this->createStub(EventListenerInterface::class);

        $calls = [];
        $high->method('handle')
            ->willReturnCallback(function () use (&$calls): void {
                $calls[] = 'high';
            });
        $low->method('handle')
            ->willReturnCallback(function () use (&$calls): void {
                $calls[] = 'low';
            });

        $this->dispatcher->addListener('foo', $low, -10);
        $this->dispatcher->addListener('foo', $high, 10);

        $this->dispatcher->dispatch(new Event(), 'foo');

        $this->assertEquals(['high', 'low'], $calls);
    }

    public function testNoListener(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->dispatcher->dispatch(new Event(), 'foo');
    }
}
