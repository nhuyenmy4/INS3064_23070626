<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showRegister(): void
    {
        Auth::requireGuest();
        $this->view('auth/register', [
            'title'  => 'Register',
            'errors' => [],
            'old'    => ['username' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        Auth::requireGuest();

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $errors = [];
        if ($username === '') {
            $errors[] = 'Username is required.';
        } elseif ($this->userModel->usernameExists($username)) {
            $errors[] = 'Username is already taken.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = 'Email is already registered.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            $this->view('auth/register', [
                'title'  => 'Register',
                'errors' => $errors,
                'old'    => ['username' => $username, 'email' => $email],
            ]);
            return;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create($username, $email, $hashed);
        $this->redirect('/login', 'Registration successful! Please log in.');
    }

    public function showLogin(): void
    {
        Auth::requireGuest();
        $this->view('auth/login', [
            'title' => 'Login',
            'error' => null,
            'old'   => ['identifier' => ''],
        ]);
    }

    public function login(): void
    {
        Auth::requireGuest();

        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';
        $remember   = !empty($_POST['remember_me']);

        $user = $identifier !== '' ? $this->userModel->findByUsernameOrEmail($identifier) : null;

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', [
                'title' => 'Login',
                'error' => 'Invalid username/email or password.',
                'old'   => ['identifier' => $identifier],
            ]);
            return;
        }

        Auth::login($user, $remember);
        $this->redirect('/products', 'Welcome back, ' . $user['username'] . '!');
    }

    public function logout(): void
    {
        Auth::logout();
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $this->redirect('/login', 'You have been logged out.');
    }

    private function view(string $viewPath, array $data = []): void
    {
        extract($data);
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $contentView = dirname(__DIR__) . "/views/{$viewPath}.php";
        require dirname(__DIR__) . '/views/layout.php';
    }

    private function redirect(string $route, string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = $message;
        $_SESSION['flash_type'] = $type;
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        header("Location: {$baseUrl}/index.php?route={$route}");
        exit;
    }
}