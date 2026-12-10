<?php

declare(strict_types=1);

namespace App\Logger;

final class EchoLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        echo $message."\n";
    }
}
