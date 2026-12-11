<?php

declare(strict_types=1);

namespace App\Model;

enum UserStatusEnum
{
    case DISACTIVATED;
    case ACTIVATED;
    case BANNED;
}
