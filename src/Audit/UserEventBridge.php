<?php

declare(strict_types=1);

namespace App\Audit;

use App\EventDispatcher\EventDispatcherInterface;
use App\Model\User;

final readonly class UserEventBridge implements \SplObserver
{
    use UserObserverTrait;

    public function __construct(
        private EventDispatcherInterface $dispatcher,
    ) {
    }

    private function doUpdate(User $user): void
    {
        $this->dispatcher->dispatch($user, 'user.status_update');
    }
}
