<?php
declare(strict_types=1);

final class TestCase
{
    public static int $assertions = 0;

    public static function assertTrue(bool $condition, string $message): void
    {
        self::$assertions++;
        if (!$condition) throw new RuntimeException($message);
    }

    public static function assertSame(mixed $expected, mixed $actual, string $message): void
    {
        self::$assertions++;
        if ($expected !== $actual) throw new RuntimeException($message . ' (attendu: ' . var_export($expected, true) . ', obtenu: ' . var_export($actual, true) . ')');
    }
}
