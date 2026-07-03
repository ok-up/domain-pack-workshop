<?php

declare(strict_types=1);

namespace Meetly\Chat;

use Meetly\Shared\Contract\UserBlocked;

final readonly class RemoveConversationOnBlockSubscriber
{
    public function __construct(
        private ConversationRepository $conversations,
    ) {
    }

    public function __invoke(UserBlocked $event): void
    {
        if (!$this->conversations->hasBetween($event->blockedByUserId, $event->blockedUserId)) {
            return;
        }

        $conversation = $this->conversations->between($event->blockedByUserId, $event->blockedUserId);

        $this->conversations->remove($conversation->id());
    }
}
