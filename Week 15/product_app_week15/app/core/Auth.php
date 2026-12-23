<?php
namespace App\Core;

use App\Models\UserModel;

class Auth
{
    private const COOKIE_NAME = 'remember_me';
    private const IDLE_TIMEOUT = 1800;        // 30 minutes without activity
    private const ABSOLUTE_TIMEOUT = 28800;   // 8 hours after login

    /** CSRF gate for state-changing requests. */
    public static function verifyCsrf(): void
    {
        Csrf::verifyRequest();
    }

    /**
     * Rate-limited credential check.
     *
     * @return array{0: ?array, 1: ?string} [user, error message]
     */
    public static function attempt(string $identifier, string $password, string $ip): array
    {
        $limiter = new RateLimiter($ip);
        if (!$limiter->attempt()) {
            return [null, $limiter->lockoutMessage()];
        }

        $userModel = new UserModel();
        $user = $identifier !== '' ? $userModel->findByUsernameOrEmail($identifier) : null;

        if (!$user || !password_verify($password, $user['password'])) {
            // Same message for unknown user and wrong password
            $error = $limiter->isLocked() ? $limiter->lockoutMessage() : 'Invalid username/email or password.';
            return [null, $error];
        }

        $limiter->clear();
        return [$user, null];
    }

    public static function enforceSessionTimeout(): void
    {
        if (empty($_SESSION['user_id'])) {
            return;
        }

        $now = time();
        $idle = $now - (int) ($_SESSION['last_activity'] ?? 0);
        $age  = $now - (int) ($_SESSION['login_at'] ?? 0);

        if ($idle > self::IDLE_TIMEOUT || $age > self::ABSOLUTE_TIMEOUT) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['flash'] = 'Your session has expired. Please log in again.';
            $_SESSION['flash_type'] = 'warning';
            return;
        }

        $_SESSION['last_activity'] = $now;
    }

    private static function startUserSession(array $user): void
    {
        session_regenerate_id(true);   // prevents session fixation
        Csrf::regenerate();
        $_SESSION['user_id']       = (int) $user['id'];
        $_SESSION['username']      = $user['username'];
        $_SESSION['login_at']      = time();
        $_SESSION['last_activity'] = time();
    }

    /** After a password change: revoke remember-me and rotate the session ID. */
    public static function refreshAfterPasswordChange(int $userId): void
    {
        (new UserModel())->saveRememberToken($userId, null);
        self::clearCookie();
        session_regenerate_id(true);
        Csrf::regenerate();
    }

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
        self::startUserSession($user);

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

        setcookie(self::COOKIE_NAME, $token, [
            'expires'  => time() + 86400 * 30,
            'path'     => '/',
            'domain'   => '',
            'secure'   => Security::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): bool
    {
        if (!empty($_SESSION['user_id'])) {
            return true;
        }
        if (empty($_COOKIE[self::COOKIE_NAME]) || !is_string($_COOKIE[self::COOKIE_NAME])) {
            return false;
        }

        $hashedToken = hash('sha256', $_COOKIE[self::COOKIE_NAME]);
        $userModel = new UserModel();
        $user = $userModel->findByRememberToken($hashedToken);

        if (!$user || !hash_equals((string) $user['remember_token'], $hashedToken)) {
            self::clearCookie();
            return false;
        }

        self::startUserSession($user);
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
        setcookie(self::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => Security::isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::COOKIE_NAME]);
    }
}