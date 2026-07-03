<?php

declare(strict_types=1);

namespace Meetly\Chat;

final class ConversationRepository
{
    /** @var array<int, Conversation> */
    private array $conversations = [];

    private int $nextId = 1;

    public function add(Conversation $conversation): void
    {
        $this->conversations[$conversation->id()] = $conversation;
    }

    public function save(Conversation $conversation): void
    {
        $this->conversations[$conversation->id()] = $conversation;
    }

    public function remove(int $id): void
    {
        unset($this->conversations[$id]);
    }

    public function byId(int $id): Conversation
    {
        return $this->conversations[$id]
            ?? throw new \RuntimeException("Conversation {$id} not found");
    }

    public function between(int $userId, int $otherUserId): Conversation
    {
        foreach ($this->conversations as $conversation) {
            if ($conversation->isBetween($userId, $otherUserId)) {
                return $conversation;
            }
        }

        throw new \RuntimeException("Conversation between {$userId} and {$otherUserId} not found");
    }

    public function hasBetween(int $userId, int $otherUserId): bool
    {
        foreach ($this->conversations as $conversation) {
            if ($conversation->isBetween($userId, $otherUserId)) {
                return true;
            }
        }

        return false;
    }

    /** @return list<Conversation> */
    public function inboxFor(int $userId): array
    {
        return array_values(array_filter(
            $this->conversations,
            fn (Conversation $conversation): bool => $conversation->hasParticipant($userId),
        ));
    }

    public function nextId(): int
    {
        return $this->nextId++;
    }
}
