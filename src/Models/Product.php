<?php
declare(strict_types=1);

namespace App\Models;

use App\Db;

class Product
{
    public static function findById(int $id): ?array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'SELECT id, name, description, price, is_active, file_path, image_path, created_at
             FROM products
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $name, string $description, float $price): ?int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO products (name, description, price)
             VALUES (:name, :description, :price)'
        );
        $stmt->execute([
            ':name'        => $name,
            ':description' => $description,
            ':price'       => $price,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function findAll(): array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query(
            'SELECT id, name, description, price, is_active, created_at
             FROM products
             ORDER BY created_at ASC'
        );
        return $stmt->fetchAll();
    }

    public static function findAllActive(): array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query(
            'SELECT id, name, description, price, image_path
             FROM products
             WHERE is_active = TRUE
             ORDER BY created_at ASC'
        );
        return $stmt->fetchAll();
    }

    public static function setActive(int $id, bool $active): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('UPDATE products SET is_active = :active WHERE id = :id');
        return $stmt->execute([
            ':active' => $active ? 1 : 0,
            ':id'     => $id,
        ]);
    }

    public static function updateProduct(int $id, string $name, string $description, float $price): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'UPDATE products
             SET name = :name, description = :description, price = :price
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'        => $name,
            ':description' => $description,
            ':price'       => $price,
            ':id'          => $id,
        ]);
    }

    public static function countAll(): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query('SELECT COUNT(*) AS total FROM products');
        return (int) $stmt->fetch()['total'];
    }

    public static function deleteProduct(int $id): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
