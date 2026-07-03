<?php

declare(strict_types=1);

namespace Meetly\Notifications;

use Meetly\Shared\Contract\MatchCreated;

final readonly class MatchNotificationSubscriber
{
    public function __construct(
        private NotificationLog $log,
    ) {
    }

    public function __invoke(MatchCreated $event): void
    {
        $text = 'У вас новий метч! Напишіть щось 👋';

        $this->log->record($event->firstUserId, $text);
        $this->log->record($event->secondUserId, $text);
    }
}
