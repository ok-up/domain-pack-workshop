<?php

declare(strict_types=1);

namespace Meetly\Chat;

use Meetly\Shared\Contract\MatchCreated;

final readonly class StartConversationOnMatchSubscriber
{
    public function __construct(
        private ConversationRepository $conversations,
    ) {
    }

    public function __invoke(MatchCreated $event): void
    {
        if ($this->conversations->hasBetween($event->firstUserId, $event->secondUserId)) {
            return;
        }

        $conversation = new Conversation(
            $this->conversations->nextId(),
            $event->firstUserId,
            $event->secondUserId,
        );

        $this->conversations->add($conversation);
    }
}
