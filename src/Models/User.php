<?php
declare(strict_types=1);

namespace App\Models;

use App\Db;

class User
{
    public static function findById(int $id): ?array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'SELECT id, name, email, role, created_at
             FROM users
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'SELECT id, name, email, password, role, created_at
             FROM users
             WHERE email = :email'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findAll(): array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query(
            'SELECT id, name, email, role, created_at
             FROM users
             ORDER BY created_at ASC'
        );
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query('SELECT COUNT(*) AS total FROM users');
        return (int) $stmt->fetch()['total'];
    }

    public static function create(string $name, string $email, string $password, string $role = 'client'): ?int
    {
        if (self::findByEmail($email)) {
            return null;
        }
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, :role)'
        );
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role'     => $role,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['client', 'admin'], true)) {
            return false;
        }
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        return $stmt->execute([':role' => $role, ':id' => $id]);
    }

    public static function updateUser(int $id, string $name, string $email, string $role): bool
    {
        $existing = self::findByEmail($email);
        if ($existing && (int) $existing['id'] !== $id) {
            return false;
        }
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'UPDATE users
             SET name = :name, email = :email, role = :role
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':role'  => $role,
            ':id'    => $id,
        ]);
    }

    public static function deleteUser(int $id): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
