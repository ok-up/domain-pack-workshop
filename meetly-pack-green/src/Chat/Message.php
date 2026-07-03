<?php

declare(strict_types=1);

namespace Meetly\Chat;

final readonly class Message
{
    public function __construct(
        public int $authorId,
        public string $body,
    ) {
    }
}
