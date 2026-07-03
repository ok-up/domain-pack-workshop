<?php

declare(strict_types=1);

namespace Meetly\Notifications;

final class NotificationLog
{
    /** @var array<int, list<string>> */
    private array $entries = [];

    public function record(int $userId, string $text): void
    {
        $this->entries[$userId][] = $text;
    }

    /** @return list<string> */
    public function allFor(int $userId): array
    {
        return $this->entries[$userId] ?? [];
    }
}
