<?php

namespace Amora\Core\Module\User\Entity;

final readonly class SessionCount
{
    public function __construct(
        public int $sessionActive1Day = 0,
        public int $sessionActive7Days = 0,
        public int $sessionActive30Days = 0,
        public int $userActive1Day = 0,
        public int $userActive7Days = 0,
        public int $userActive30Days = 0,
    ) {
    }
}
