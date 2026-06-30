<?php
declare(strict_types=1);

namespace App\Models;

use App\Db;

class Booking
{
    public const AVAILABLE_TIMES = [
        '09:00', '10:00', '11:00', '12:00',
        '14:00', '15:00', '16:00', '17:00', '18:00',
    ];

    public static function findById(int $id): ?array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'SELECT b.id, b.user_id, b.scheduled_date, b.scheduled_time,
                    b.notes, b.status, b.admin_note,
                    b.created_at, b.updated_at,
                    u.name AS user_name, u.email AS user_email
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             WHERE b.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $booking = $stmt->fetch();
        return $booking ?: null;
    }

    public static function findByUserId(int $userId): array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'SELECT id, scheduled_date, scheduled_time, notes, status, created_at
             FROM bookings
             WHERE user_id = :uid
             ORDER BY scheduled_date DESC, scheduled_time DESC'
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public static function findAll(): array
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query(
            'SELECT b.id, b.scheduled_date, b.scheduled_time, b.notes,
                    b.status, b.created_at,
                    u.id AS user_id, u.name AS user_name, u.email AS user_email
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             ORDER BY
                 CASE b.status
                    WHEN "pending"   THEN 1
                    WHEN "accepted"  THEN 2
                    WHEN "completed" THEN 3
                    WHEN "rejected"  THEN 4
                 END,
                 b.scheduled_date DESC,
                 b.scheduled_time DESC'
        );
        return $stmt->fetchAll();
    }

    public static function create(int $userId, string $date, string $time, ?string $notes = null): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO bookings (user_id, scheduled_date, scheduled_time, notes, status)
             VALUES (:uid, :date, :time, :notes, "pending")'
        );
        $stmt->execute([
            ':uid'   => $userId,
            ':date'  => $date,
            ':time'  => $time,
            ':notes' => $notes,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateStatus(int $id, string $status, ?string $adminNote = null): bool
    {
        if (!in_array($status, ['pending', 'accepted', 'rejected', 'completed'], true)) {
            return false;
        }
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'UPDATE bookings
             SET status = :status, admin_note = :note
             WHERE id = :id'
        );
        return $stmt->execute([
            ':status' => $status,
            ':note'   => $adminNote,
            ':id'     => $id,
        ]);
    }

    public static function deleteIfOwnedAndPending(int $id, int $userId): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare(
            'DELETE FROM bookings
             WHERE id = :id AND user_id = :uid AND status = "pending"'
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public static function deleteBooking(int $id): bool
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public static function countByUserId(int $userId): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM bookings WHERE user_id = :uid');
        $stmt->execute([':uid' => $userId]);
        return (int) $stmt->fetch()['total'];
    }

    public static function countByStatus(string $status): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM bookings WHERE status = :status');
        $stmt->execute([':status' => $status]);
        return (int) $stmt->fetch()['total'];
    }

    public static function countAll(): int
    {
        $pdo  = Db::connect();
        $stmt = $pdo->query('SELECT COUNT(*) AS total FROM bookings');
        return (int) $stmt->fetch()['total'];
    }

    public static function findRecent(int $limit = 5): array
    {
        $pdo   = Db::connect();
        $limit = max(1, $limit);
        $stmt  = $pdo->query(
            "SELECT b.id, b.scheduled_date, b.scheduled_time, b.status,
                    b.admin_note, b.created_at,
                    u.name AS user_name, u.email AS user_email
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             ORDER BY b.created_at DESC
             LIMIT {$limit}"
        );
        return $stmt->fetchAll();
    }

    public static function countLast6Months(?int $userId = null): array
    {
        $pdo   = Db::connect();
        $where = $userId !== null ? 'WHERE user_id = :uid AND ' : 'WHERE ';
        $sql   = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
                         COUNT(*) AS total
                  FROM bookings
                  {$where} created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                  GROUP BY month_key
                  ORDER BY month_key ASC";
        $stmt  = $pdo->prepare($sql);
        if ($userId !== null) {
            $stmt->execute([':uid' => $userId]);
        } else {
            $stmt->execute();
        }
        $rows   = $stmt->fetchAll();
        $result = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthKey          = date('Y-m', strtotime("-{$i} months"));
            $result[$monthKey] = 0;
        }
        foreach ($rows as $r) {
            $result[$r['month_key']] = (int) $r['total'];
        }
        return $result;
    }
}
