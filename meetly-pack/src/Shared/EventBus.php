<?php

declare(strict_types=1);

namespace Meetly\Shared;

interface EventBus
{
    public function publish(object $event): void;
}
