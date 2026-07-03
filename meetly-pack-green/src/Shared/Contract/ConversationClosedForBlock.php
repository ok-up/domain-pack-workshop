<?php

declare(strict_types=1);

namespace Meetly\Shared\Contract;

/**
 * Cross-context fact: a pair's conversation was closed because of a block.
 * A constatation, not a command — it does not reveal which side blocked
 * the other to any consumer.
 */
final readonly class ConversationClosedForBlock
{
    public function __construct(
        public int $firstUserId,
        public int $secondUserId,
    ) {
    }
}
