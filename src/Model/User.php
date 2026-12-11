<?php

declare(strict_types=1);

namespace App\Model;

use SplObserver;

class User implements \SplSubject
{
    private \SplObjectStorage $observers;

    private UserStatusEnum $status = UserStatusEnum::DISACTIVATED;

    public function __construct(
        private string $email,
    ) {
        $this->observers = new \SplObjectStorage();
    }

    public function activate(): void
    {
        $this->status = UserStatusEnum::ACTIVATED;
        $this->notify();
    }

    public function ban(): void
    {
        $this->status = UserStatusEnum::BANNED;
        $this->notify();
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getStatus(): UserStatusEnum
    {
        return $this->status;
    }

    public function attach(SplObserver $observer): void
    {
        $this->observers->offsetSet($observer);
    }

    public function detach(SplObserver $observer): void
    {
        $this->observers->offsetUnset($observer);
    }

    public function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
}
