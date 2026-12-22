<?php
namespace App\Core;

use App\Models\UserModel;

class Auth
{
    private const COOKIE_NAME = 'remember_me';

    public static function check(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            return true;
        }
        return self::validateRememberMe();
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        $userModel = new UserModel();
        return $userModel->findById((int) $_SESSION['user_id']);
    }

    public static function login(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];

        if ($remember) {
            self::rememberMe((int) $user['id']);
        }
    }

    public static function rememberMe(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);

        $userModel = new UserModel();
        $userModel->saveRememberToken($userId, $hashedToken);

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie(self::COOKIE_NAME, $token, [
            'expires'  => time() + 86400 * 30,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            return true;
        }
        if (empty($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }

        $hashedToken = hash('sha256', (string) $_COOKIE[self::COOKIE_NAME]);
        $userModel = new UserModel();
        $user = $userModel->findByRememberToken($hashedToken);

        if (!$user) {
            self::clearCookie();
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    }

    public static function logout(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $userModel = new UserModel();
            $userModel->saveRememberToken((int) $_SESSION['user_id'], null);
        }

        self::clearCookie();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header("Location: {$baseUrl}/index.php?route=/login");
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            header("Location: {$baseUrl}/index.php?route=/products");
            exit;
        }
    }

    private static function clearCookie(): void
    {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie(self::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::COOKIE_NAME]);
    }
}