<?php

declare(strict_types=1);

namespace Meetly\Discovery;

final class Blocks
{
    /** @var array<string, true> */
    private array $blocks = [];

    public function record(int $blockedByUserId, int $blockedUserId): void
    {
        $this->blocks[$blockedByUserId . ':' . $blockedUserId] = true;
    }

    public function has(int $blockedByUserId, int $blockedUserId): bool
    {
        return isset($this->blocks[$blockedByUserId . ':' . $blockedUserId]);
    }
}
