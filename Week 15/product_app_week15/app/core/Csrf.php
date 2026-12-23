<?php
namespace App\Core;

/**
 * One random token per session, embedded in every form and checked on every POST.
 */
class Csrf
{
    private const KEY = 'csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    /** Hidden input to place inside every <form method="POST">. */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function validate(mixed $submitted): bool
    {
        $expected = $_SESSION[self::KEY] ?? '';
        return is_string($submitted)
            && is_string($expected)
            && $expected !== ''
            && hash_equals($expected, $submitted);   // timing-safe comparison
    }

    /** Stops the request with 403 Forbidden when the token is missing or wrong. */
    public static function verifyRequest(): void
    {
        // AJAX sends the X-CSRF-Token header; normal forms send a hidden field
        if (!self::validate($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null)) {
            Security::abort(403, '403 Forbidden', 'Invalid or missing CSRF token. Please reload the page and try again.');
        }
    }

    /** Called after login so a pre-login token cannot be reused. */
    public static function regenerate(): void
    {
        $_SESSION[self::KEY] = bin2hex(random_bytes(32));
    }
}
