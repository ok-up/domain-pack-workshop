<?php

declare(strict_types=1);

namespace Meetly\Blocking;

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
        // Blocking someone twice is a silent no-op: must not publish a second UserBlocked.
        if ($this->blocks->has($blockedByUserId, $blockedUserId)) {
            return;
        }

        $this->blocks->record($blockedByUserId, $blockedUserId);

        $this->bus->publish(new UserBlocked($blockedByUserId, $blockedUserId));
    }
}
