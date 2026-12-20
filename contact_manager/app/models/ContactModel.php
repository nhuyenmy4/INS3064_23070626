<?php
// app/models/ContactModel.php
namespace App\Models;

class ContactModel extends Model
{
    public function getAll(string $search = ''): array
    {
        if ($search !== '') {
            $stmt = $this->db->prepare(
                "SELECT * FROM contacts WHERE name LIKE :name OR email LIKE :email ORDER BY created_at DESC"
            );
            $keyword = "%{$search}%";
            $stmt->execute(['name' => $keyword, 'email' => $keyword]);
            return $stmt->fetchAll();
        }

        $stmt = $this->db->query("SELECT * FROM contacts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM contacts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT id FROM contacts WHERE email = :email AND id != :id");
            $stmt->execute(['email' => $email, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM contacts WHERE email = :email");
            $stmt->execute(['email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO contacts (name, email, phone, group_name, notes)
                VALUES (:name, :email, :phone, :group_name, :notes)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'group_name' => $data['group_name'],
            'notes'      => $data['notes'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE contacts
                SET name = :name, email = :email, phone = :phone, group_name = :group_name, notes = :notes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'         => $id,
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'group_name' => $data['group_name'],
            'notes'      => $data['notes'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM contacts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}