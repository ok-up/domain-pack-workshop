<?php

declare(strict_types=1);

namespace Meetly\Chat;

final class Conversation
{
    /** @var list<Message> */
    private array $messages;

    private bool $closed = false;

    public function __construct(
        private int $id,
        private int $firstUserId,
        private int $secondUserId,
        array $messages = [],
    ) {
        $this->messages = array_values($messages);
    }

    public function id(): int
    {
        return $this->id;
    }

    public function hasParticipant(int $userId): bool
    {
        return $userId === $this->firstUserId || $userId === $this->secondUserId;
    }

    public function isBetween(int $userId, int $otherUserId): bool
    {
        return ($userId === $this->firstUserId && $otherUserId === $this->secondUserId)
            || ($userId === $this->secondUserId && $otherUserId === $this->firstUserId);
    }

    public function addMessage(Message $message): void
    {
        if ($this->closed) {
            throw new \DomainException("Conversation {$this->id} is not available");
        }

        $this->messages[] = $message;
    }

    /** @return list<Message> */
    public function messages(): array
    {
        return $this->messages;
    }

    public function close(): void
    {
        $this->closed = true;
    }

    public function isClosed(): bool
    {
        return $this->closed;
    }
}
