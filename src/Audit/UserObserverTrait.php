<?php

declare(strict_types=1);

namespace App\Audit;

use App\Model\User;

trait UserObserverTrait
{
    public function update(\SplSubject $subject): void
    {
        if (!$subject instanceof User) {
            throw new \LogicException(sprintf(
                'Subject "%s" not supported. Observe only "%s".',
                $subject::class,
                User::class,
            ));
        }

        $this->doUpdate($subject);
    }

    abstract private function doUpdate(User $user): void;
}
