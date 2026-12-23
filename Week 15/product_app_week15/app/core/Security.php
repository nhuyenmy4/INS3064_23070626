<?php
namespace App\Core;

/**
 * Security headers, session settings, error handling and safe input reading.
 */
class Security
{
    public static function sendHeaders(): void
    {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        // "img-src data:" is needed for the SVG icons inside Bootstrap's CSS (e.g. the <select> arrow).
        header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net https://code.jquery.com; img-src 'self' data:");
    }

    public static function isHttps(): bool
    {
        return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    }

    public static function startSession(): void
    {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function configureErrors(bool $debug): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', dirname(__DIR__, 2) . '/storage/logs/php-error.log');

        set_exception_handler(function (\Throwable $e) use ($debug): void {
            error_log((string) $e);
            self::abort(500, 'Something went wrong', $debug ? $e->getMessage() : 'Please try again later.');
        });
    }

    public static function wantsJson(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_starts_with(self::path(), '/api/');
    }

    /** The requested route, from ?route= or from the URL path. */
    public static function path(): string
    {
        $route = self::input($_GET, 'route');
        if ($route === '') {
            $route = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            $script = $_SERVER['SCRIPT_NAME'] ?? '';
            $base = rtrim(dirname($script), '/\\');

            if ($script !== '' && str_starts_with($route, $script)) {
                $route = substr($route, strlen($script));
            } elseif ($base !== '' && str_starts_with($route, $base)) {
                $route = substr($route, strlen($base));
            }
        }
        return '/' . trim($route, '/');
    }

    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    /** Sends a minimal, escaped error page and stops. */
    public static function abort(int $status, string $title, string $message): never
    {
        if (self::wantsJson()) {
            self::json(['success' => false, 'errors' => (object) [], 'message' => $message], $status);
        }
        http_response_code($status);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>'
            . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title></head><body><h1>'
            . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1><p>'
            . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p></body></html>';
        exit;
    }

    /**
     * Reads a string from $_GET / $_POST. Arrays (e.g. name[]=x) become ''
     * so they cannot crash trim() or password_verify().
     */
    public static function input(array $source, string $key): string
    {
        $value = $source[$key] ?? '';
        return is_string($value) ? $value : '';
    }
}
