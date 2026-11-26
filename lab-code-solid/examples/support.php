<?php

declare(strict_types=1);

function expectSame(mixed $expected, mixed $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(sprintf(
            '%s : attendu %s, obtenu %s',
            $message,
            var_export($expected, true),
            var_export($actual, true)
        ));
    }

    echo 'Test OK : ' . $message . PHP_EOL;
}
