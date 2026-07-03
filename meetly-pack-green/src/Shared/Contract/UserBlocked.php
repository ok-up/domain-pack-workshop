<?php

declare(strict_types=1);

namespace Meetly\Shared\Contract;

/**
 * Cross-context fact: one profile made a safety decision about another.
 * Directed — blockedByUserId blocking blockedUserId does not imply the
 * reverse. Owned by neither context.
 */
final readonly class UserBlocked
{
    public function __construct(
        public int $blockedByUserId,
        public int $blockedUserId,
    ) {
    }
}
