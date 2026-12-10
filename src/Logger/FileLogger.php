<?php

declare(strict_types=1);

namespace App\Logger;

readonly class FileLogger implements LoggerInterface
{
    public function __construct(
        private string $path,
    ) {
    }

    public function log(string $message): void
    {
        file_put_contents($this->path, $message."\n", FILE_APPEND);
    }
}
