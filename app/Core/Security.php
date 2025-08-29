<?php

declare(strict_types=1);

namespace App\Core;

final class Security
{
    public static function h(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); // XSS対策
    }

    public static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function csrfToken(): string
    {
        self::ensureSession();
        $t = bin2hex(random_bytes(32));
        $_SESSION['csrf'] = $t;
        $_SESSION['csrf_exp'] = time() + 900; // 15分有効
        return $t;
    }

    public static function verifyCsrf(?string $t): bool
    {
        self::ensureSession();
        $ok = isset($_SESSION['csrf'], $_SESSION['csrf_exp'])
            && hash_equals($_SESSION['csrf'], (string)$t)
            && $_SESSION['csrf_exp'] >= time();
        if ($ok) {
            unset($_SESSION['csrf'], $_SESSION['csrf_exp']);
        }
        return $ok;
    }
}
