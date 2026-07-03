<?php

declare(strict_types=1);

namespace Meetly\Discovery;

use Meetly\Shared\Contract\UserBlocked;
use Meetly\Shared\EventBus;

final readonly class BlockUserHandler
{
    public function __construct(
        private Blocks $blocks,
        private EventBus $bus,
    ) {
    }

    public function handle(int $blockedByUserId, int $blockedUserId): void
    {
        // A block that is already recorded is a silent no-op:
        // blocking twice must not publish a second UserBlocked.
        if ($this->blocks->has($blockedByUserId, $blockedUserId)) {
            return;
        }

        $this->blocks->record($blockedByUserId, $blockedUserId);

        $this->bus->publish(new UserBlocked($blockedByUserId, $blockedUserId));
    }
}
