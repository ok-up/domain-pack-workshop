<?php

declare(strict_types=1);

namespace Meetly\Tests;

abstract class TestCase
{
    protected function assertTrue(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertSame(mixed $expected, mixed $actual, string $message): void
    {
        if ($expected !== $actual) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertCount(int $expected, array $items, string $message): void
    {
        if (count($items) !== $expected) {
            throw new \RuntimeException($message);
        }
    }

    protected function assertEmpty(array $items, string $message): void
    {
        if ($items !== []) {
            throw new \RuntimeException($message);
        }
    }

    protected function fail(string $message): never
    {
        throw new \RuntimeException($message);
    }
}
