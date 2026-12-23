<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Models\UserModel;

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        Auth::requireAuth();
        $this->userModel = new UserModel();
    }

    public function profile(): void
    {
        $user = Auth::user();
        $this->view('user/profile', [
            'title'  => 'My Profile',
            'user'   => $user,
            'errors' => [],
        ]);
    }

    public function updateEmail(): void
    {
        $user  = Auth::user();
        $email = trim(Security::input($_POST, 'email'));

        $errors = [];
        if ($email === '' || mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email, (int) $user['id'])) {
            $errors[] = 'This email is already in use by another account.';
        }

        if (!empty($errors)) {
            $user['email'] = $email;
            $this->view('user/profile', [
                'title'  => 'My Profile',
                'user'   => $user,
                'errors' => $errors,
            ]);
            return;
        }

        $this->userModel->updateEmail((int) $user['id'], $email);
        $this->redirect('/profile', 'Email updated successfully!');
    }

    public function showChangePassword(): void
    {
        $this->view('user/change-password', [
            'title'  => 'Change Password',
            'errors' => [],
        ]);
    }

    public function changePassword(): void
    {
        $user    = Auth::user();
        $current = Security::input($_POST, 'current_password');
        $new     = Security::input($_POST, 'new_password');
        $confirm = Security::input($_POST, 'confirm_password');

        $errors = [];
        if (!password_verify($current, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        if (strlen($new) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }
        if ($new !== $confirm) {
            $errors[] = 'New passwords do not match.';
        }

        if (!empty($errors)) {
            $this->view('user/change-password', [
                'title'  => 'Change Password',
                'errors' => $errors,
            ]);
            return;
        }

        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $this->userModel->updatePassword((int) $user['id'], $hashed);
        Auth::refreshAfterPasswordChange((int) $user['id']);
        $this->redirect('/profile', 'Password changed successfully!');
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