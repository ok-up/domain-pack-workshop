<?php

declare(strict_types=1);

namespace Meetly\Shared\Contract;

/**
 * Cross-context fact: one user blocked another. Owned by neither context.
 */
final readonly class UserBlocked
{
    public function __construct(
        public int $blockedByUserId,
        public int $blockedUserId,
    ) {
    }
}
