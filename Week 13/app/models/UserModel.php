<?php
namespace App\Models;

class UserModel extends Model
{
    public function create(string $username, string $email, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)"
        );
        return $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'password' => $hashedPassword,
        ]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1"
        );
        $stmt->execute(['username' => $identifier, 'email' => $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return (bool) $stmt->fetch();
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                "SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1"
            );
            $stmt->execute(['email' => $email, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function updateEmail(int $id, string $email): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET email = :email WHERE id = :id");
        return $stmt->execute(['id' => $id, 'email' => $email]);
    }

    public function updatePassword(int $id, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute(['id' => $id, 'password' => $hashedPassword]);
    }

    public function saveRememberToken(int $id, ?string $hashedToken): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
        return $stmt->execute(['id' => $id, 'token' => $hashedToken]);
    }

    public function findByRememberToken(string $hashedToken): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE remember_token = :token LIMIT 1"
        );
        $stmt->execute(['token' => $hashedToken]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}