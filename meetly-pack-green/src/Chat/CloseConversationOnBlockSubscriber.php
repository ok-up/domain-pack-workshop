<?php

declare(strict_types=1);

namespace Meetly\Chat;

use Meetly\Shared\Contract\ConversationClosedForBlock;
use Meetly\Shared\Contract\UserBlocked;
use Meetly\Shared\EventBus;

final readonly class CloseConversationOnBlockSubscriber
{
    public function __construct(
        private ConversationRepository $conversations,
        private EventBus $bus,
    ) {
    }

    public function __invoke(UserBlocked $event): void
    {
        if (!$this->conversations->hasBetween($event->blockedByUserId, $event->blockedUserId)) {
            return;
        }

        $conversation = $this->conversations->between($event->blockedByUserId, $event->blockedUserId);

        if ($conversation->isClosed()) {
            return;
        }

        $conversation->close();
        $this->conversations->save($conversation);

        $this->bus->publish(new ConversationClosedForBlock($event->blockedByUserId, $event->blockedUserId));
    }
}
