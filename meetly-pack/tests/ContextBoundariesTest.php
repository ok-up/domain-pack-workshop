<?php

declare(strict_types=1);

namespace Meetly\Tests;

final class ContextBoundariesTest extends TestCase
{
    public function test_contexts_do_not_import_each_other(): void
    {
        $root = dirname(__DIR__);
        $src = $root . '/src';

        $contexts = [];
        foreach (new \DirectoryIterator($src) as $entry) {
            if ($entry->isDir() && !$entry->isDot() && $entry->getFilename() !== 'Shared') {
                $contexts[] = $entry->getFilename();
            }
        }
        sort($contexts);

        $violations = [];

        foreach (array_merge($contexts, ['Shared']) as $dir) {
            $forbidden = [];
            foreach ($contexts as $other) {
                if ($other !== $dir) {
                    $forbidden[] = 'Meetly\\' . $other . '\\';
                }
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($src . '/' . $dir, \FilesystemIterator::SKIP_DOTS),
            );

            foreach ($iterator as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $lines = file($file->getPathname()) ?: [];
                foreach ($lines as $index => $line) {
                    foreach ($forbidden as $namespace) {
                        if (str_contains($line, $namespace)) {
                            $violations[] = sprintf(
                                'порушення межі контексту: %s:%d імпортує %s — контексти спілкуються лише через Shared\Contract',
                                substr($file->getPathname(), strlen($root) + 1),
                                $index + 1,
                                $namespace,
                            );
                        }
                    }
                }
            }
        }

        if ($violations !== []) {
            $this->fail(implode('; ', $violations));
        }
    }
}
