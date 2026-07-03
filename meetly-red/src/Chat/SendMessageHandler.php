<?php

declare(strict_types=1);

namespace Meetly\Chat;

final readonly class SendMessageHandler
{
    public function __construct(
        private ConversationRepository $conversations,
    ) {
    }

    public function handle(int $conversationId, int $authorId, string $body): void
    {
        $conversation = $this->conversations->byId($conversationId);

        if (!$conversation->hasParticipant($authorId)) {
            throw new \DomainException("User {$authorId} is not a participant of conversation {$conversationId}");
        }

        $conversation->addMessage(new Message($authorId, $body));
        $this->conversations->save($conversation);
    }
}
