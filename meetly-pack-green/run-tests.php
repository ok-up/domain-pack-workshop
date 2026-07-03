<?php

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/bootstrap.php';

function shortMessage(string $message): string
{
    $line = trim(explode("\n", $message, 2)[0]);
    $capped = preg_replace('/^(.{100}).+/us', '$1…', $line);

    return is_string($capped) ? $capped : $line;
}

function failureSpot(\Throwable $e): string
{
    $file = $e->getFile();
    $line = $e->getLine();

    if (!str_ends_with($file, 'Test.php')) {
        foreach ($e->getTrace() as $frame) {
            if (isset($frame['file'], $frame['line']) && str_ends_with((string) $frame['file'], 'Test.php')) {
                $file = (string) $frame['file'];
                $line = (int) $frame['line'];
                break;
            }
        }
    }

    if (str_starts_with($file, __DIR__ . '/')) {
        $file = substr($file, strlen(__DIR__) + 1);
    }

    return $file . ':' . $line;
}

$total = 0;
$failed = 0;

$files = glob(__DIR__ . '/tests/*Test.php') ?: [];
sort($files);

foreach ($files as $file) {
    $class = 'Meetly\\Tests\\' . basename($file, '.php');

    if (!class_exists($class)) {
        $total++;
        $failed++;
        echo "\033[31m✗\033[0m " . basename($file) . " — клас {$class} не знайдено\n";
        continue;
    }

    $methods = array_filter(get_class_methods($class), fn (string $m): bool => str_starts_with($m, 'test'));

    foreach ($methods as $method) {
        $total++;

        try {
            $case = new $class();
            $case->{$method}();
            echo "\033[32m✓\033[0m {$method}\n";
        } catch (\Throwable $e) {
            $failed++;
            echo "\033[31m✗\033[0m {$method} — " . shortMessage($e->getMessage())
                . " \033[2m" . failureSpot($e) . "\033[0m\n";
        }
    }
}

echo "\n";

if ($failed === 0) {
    echo "\033[1;32m✓ ВСІ {$total} ТЕСТІВ ПРОЙШЛИ\033[0m\n";
    exit(0);
}

echo "\033[1;31m✗ {$failed} З {$total} ПРОВАЛЕНО\033[0m\n";
exit(1);
