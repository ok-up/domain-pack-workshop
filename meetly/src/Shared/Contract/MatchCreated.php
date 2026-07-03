<?php

declare(strict_types=1);

namespace Meetly\Shared\Contract;

/**
 * Cross-context fact: a mutual like happened. Owned by neither context.
 */
final readonly class MatchCreated
{
    public function __construct(
        public int $firstUserId,
        public int $secondUserId,
    ) {
    }
}
