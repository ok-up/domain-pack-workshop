<?php

declare(strict_types=1);

namespace Meetly\Discovery;

use Meetly\Shared\Contract\MatchCreated;
use Meetly\Shared\EventBus;

final readonly class LikeProfileHandler
{
    public function __construct(
        private Likes $likes,
        private EventBus $bus,
    ) {
    }

    public function handle(int $fromUserId, int $toUserId): void
    {
        // A like that is already recorded is a silent no-op:
        // liking twice must not publish a second MatchCreated.
        if ($this->likes->has($fromUserId, $toUserId)) {
            return;
        }

        $this->likes->record($fromUserId, $toUserId);

        if ($this->likes->has($toUserId, $fromUserId)) {
            $this->bus->publish(new MatchCreated($fromUserId, $toUserId));
        }
    }
}
