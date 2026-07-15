<?php

namespace App\Core;

class View
{
    private static array $sections = [];
    private static ?string $currentSection = null;
    private static string $layout = 'main';

    public static function render(string $view, array $data = []): void
    {
        if (!isset($data['user'])) {
            $data['user'] = [
                'name'  => Session::get('user_name'),
                'email' => Session::get('user_email'),
            ];
        }
        extract($data);

        ob_start();
        require VIEW_PATH . '/' . $view . '.php';
        $content = ob_get_clean();

        $layoutFile = VIEW_PATH . '/layouts/' . self::$layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    public static function renderPartial(string $view, array $data = []): void
    {
        extract($data);
        require VIEW_PATH . '/' . $view . '.php';
    }

    public static function setLayout(string $layout): void
    {
        self::$layout = $layout;
    }

    public static function section(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    public static function endSection(): void
    {
        if (self::$currentSection) {
            self::$sections[self::$currentSection] = ob_get_clean();
            self::$currentSection = null;
        }
    }

    public static function getSection(string $name): string
    {
        return self::$sections[$name] ?? '';
    }

    public static function hasSection(string $name): bool
    {
        return isset(self::$sections[$name]);
    }

    public static function escape(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function old(string $key, string $default = ''): string
    {
        return Session::getFlash('_old.' . $key, $default);
    }

    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    public static function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        self::redirect($referer);
    }

    public static function withErrors(array $errors): void
    {
        Session::setFlash('_errors', $errors);
    }

    public static function withInput(): void
    {
        Session::setFlash('_old', $_POST);
    }

    public static function getErrors(): array
    {
        return Session::getFlash('_errors', []);
    }

    public static function hasErrors(): bool
    {
        return Session::hasFlash('_errors');
    }

    public static function error(string $field): string
    {
        $errors = Session::getFlash('_errors', []);
        return $errors[$field][0] ?? '';
    }

    public static function hasError(string $field): bool
    {
        $errors = Session::getFlash('_errors', []);
        return isset($errors[$field]);
    }

    public static function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}
