<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;
use PDO;

final class Counsellor {

    public static function all(): array {
        $stmt = Database::pdo()->query("
            SELECT c.counsellor_id, c.full_name, c.specialization, c.email, c.created_at,
                   COUNT(s.session_id) AS total_sessions
            FROM counsellors c
            LEFT JOIN sessions s ON s.counsellor_id = c.counsellor_id
            GROUP BY c.counsellor_id, c.full_name, c.specialization, c.email, c.created_at
            ORDER BY c.counsellor_id ASC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT c.counsellor_id, c.full_name, c.specialization, c.email, c.created_at,
                   COUNT(s.session_id) AS total_sessions
            FROM counsellors c
            LEFT JOIN sessions s ON s.counsellor_id = c.counsellor_id
            WHERE c.counsellor_id = :id
            GROUP BY c.counsellor_id, c.full_name, c.specialization, c.email, c.created_at
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email, int $excludeId = 0): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT counsellor_id, full_name, email
            FROM counsellors
            WHERE email = :email AND counsellor_id != :exclude_id
        ");
        $stmt->execute([':email' => $email, ':exclude_id' => $excludeId]);
        return $stmt->fetch() ?: null;
    }

    public static function search(string $q): array {
        $term = "%{$q}%";
        $stmt = Database::pdo()->prepare("
            SELECT counsellor_id, full_name, specialization, email
            FROM counsellors
            WHERE full_name LIKE :q1 OR specialization LIKE :q2 OR email LIKE :q3
            ORDER BY full_name ASC
            LIMIT 20
        ");
        $stmt->execute([':q1' => $term, ':q2' => $term, ':q3' => $term]);
        return $stmt->fetchAll();
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare("
            INSERT INTO counsellors (full_name, specialization, email)
            VALUES (:full_name, :specialization, :email)
        ");
        $stmt->execute([
            ':full_name'      => $d['full_name'],
            ':specialization' => $d['specialization'],
            ':email'          => $d['email'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare("
            UPDATE counsellors
            SET full_name      = :full_name,
                specialization = :specialization,
                email          = :email
            WHERE counsellor_id = :id
        ");
        $stmt->execute([
            ':id'             => $id,
            ':full_name'      => $d['full_name'],
            ':specialization' => $d['specialization'],
            ':email'          => $d['email'],
        ]);
        return $stmt->rowCount();
    }

    public static function delete(int $id): int {
        $stmt = Database::pdo()->prepare("DELETE FROM counsellors WHERE counsellor_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public static function listForSelect(): array {
        $stmt = Database::pdo()->query("
            SELECT counsellor_id, full_name, specialization, email,
                   CONCAT(full_name, ' (', specialization, ')') AS label
            FROM counsellors
            ORDER BY full_name ASC
        ");
        return $stmt->fetchAll();
    }

    public static function counts(): array {
        $stmt = Database::pdo()->query("
            SELECT COUNT(*) AS total FROM counsellors
        ");
        $res = $stmt->fetch();
        return [
            'total' => (int)($res['total'] ?? 0),
        ];
    }
}
