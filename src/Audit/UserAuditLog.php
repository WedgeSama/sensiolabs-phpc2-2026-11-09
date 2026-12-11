<?php

declare(strict_types=1);

namespace App\Audit;

use App\Logger\LoggerInterface;
use App\Model\User;
use App\Model\UserStatusEnum;

final readonly class UserAuditLog implements \SplObserver
{
    use UserObserverTrait;

    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    private function doUpdate(User $user): void
    {
        $this->logger->log(sprintf(
            '[AUDIT] %s -> %s',
            $user->getEmail(),
            match ($user->getStatus()) {
                UserStatusEnum::ACTIVATED => 'active',
                UserStatusEnum::BANNED => 'banned',
            },
        ));
    }
}
