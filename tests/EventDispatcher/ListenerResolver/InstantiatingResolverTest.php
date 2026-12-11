<?php

namespace App\Tests\EventDispatcher\ListenerResolver;

use App\EventDispatcher\ListenerResolver\InstantiatingResolver;
use App\LazyResolvedExampleListener;
use PHPUnit\Framework\TestCase;

class InstantiatingResolverTest extends TestCase
{
    private InstantiatingResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new InstantiatingResolver();
    }

    public function testClassNameGiveInstance(): void
    {
        $listener = $this->resolver->resolve(LazyResolvedExampleListener::class);

        $this->assertInstanceOf(LazyResolvedExampleListener::class, $listener);
    }

    public function testClassNotExist(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->resolver->resolve('None\\Existing\\Class');
    }
}
