<?php

declare(strict_types=1);

namespace Meetly\Shared;

final class InMemoryEventBus implements EventBus
{
    /** @var list<object> */
    public array $published = [];

    /** @var array<string, list<callable>> */
    private array $subscribers = [];

    public function subscribe(string $eventClass, callable $subscriber): void
    {
        $this->subscribers[$eventClass][] = $subscriber;
    }

    public function publish(object $event): void
    {
        $this->published[] = $event;

        foreach ($this->subscribers[$event::class] ?? [] as $subscriber) {
            $subscriber($event);
        }
    }
}
