<?php
namespace App\Models;

use PDO;

class ProductModel extends Model
{
    public function countFiltered(string $search = '', ?int $categoryId = null): int
    {
        [$whereSql, $params] = $this->buildWhere($search, $categoryId);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products p {$whereSql}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getPaginated(string $search = '', ?int $categoryId = null, int $limit = 10, int $offset = 0): array
    {
        [$whereSql, $params] = $this->buildWhere($search, $categoryId);
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                {$whereSql}
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function buildWhere(string $search, ?int $categoryId): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = "p.name LIKE :search";
            $params[':search'] = "%{$search}%";
        }
        if ($categoryId !== null && $categoryId > 0) {
            $conditions[] = "p.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$whereSql, $params];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO products (name, description, price, category_id, image)
                VALUES (:name, :description, :price, :category_id, :image)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name'        => $data['name'],
            'description' => $data['description'],
            'price'       => $data['price'],
            'category_id' => $data['category_id'] ?: null,
            'image'       => $data['image'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE products
                SET name = :name, description = :description, price = :price, category_id = :category_id, image = :image
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'name'        => $data['name'],
            'description' => $data['description'],
            'price'       => $data['price'],
            'category_id' => $data['category_id'] ?: null,
            'image'       => $data['image'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}