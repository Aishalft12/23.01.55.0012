<?php

namespace App\Core;

class Logger
{
    private static ?string $logDir = null;

    public static function init(): void
    {
        self::$logDir = STORAGE_PATH . '/logs';
        if (!is_dir(self::$logDir)) {
            mkdir(self::$logDir, 0755, true);
        }
    }

    public static function error(string $message, array $context = []): void
    {
        self::log('ERROR', $message, $context);
    }

    public static function warning(string $message, array $context = []): void
    {
        self::log('WARNING', $message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::log('INFO', $message, $context);
    }

    private static function log(string $level, string $message, array $context): void
    {
        if (!self::$logDir) {
            self::init();
        }

        $date = date('Y-m-d');
        $time = date('H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        $line = "[{$date} {$time}] {$level}: {$message}{$contextStr}" . PHP_EOL;

        $file = self::$logDir . '/app-' . $date . '.log';
        file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    public static function getRecentLogs(int $lines = 50): array
    {
        self::init();
        $file = self::$logDir . '/app-' . date('Y-m-d') . '.log';

        if (!file_exists($file)) {
            return [];
        }

        $content = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return array_slice($content, -$lines);
    }
}
