<?php

declare(strict_types=1);

namespace Meetly\Discovery;

final class Likes
{
    /** @var array<string, true> */
    private array $likes = [];

    public function record(int $fromUserId, int $toUserId): void
    {
        $this->likes[$fromUserId . ':' . $toUserId] = true;
    }

    public function has(int $fromUserId, int $toUserId): bool
    {
        return isset($this->likes[$fromUserId . ':' . $toUserId]);
    }
}
