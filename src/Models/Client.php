<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;
use PDO;

final class Client {

    public static function all(): array {
        $stmt = Database::pdo()->query("
            SELECT cl.client_id, cl.full_name, cl.phone, cl.email, cl.created_at,
                   COUNT(s.session_id) AS total_sessions
            FROM clients cl
            LEFT JOIN sessions s ON s.client_id = cl.client_id
            GROUP BY cl.client_id, cl.full_name, cl.phone, cl.email, cl.created_at
            ORDER BY cl.client_id ASC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT cl.client_id, cl.full_name, cl.phone, cl.email, cl.created_at,
                   COUNT(s.session_id) AS total_sessions
            FROM clients cl
            LEFT JOIN sessions s ON s.client_id = cl.client_id
            WHERE cl.client_id = :id
            GROUP BY cl.client_id, cl.full_name, cl.phone, cl.email, cl.created_at
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email, int $excludeId = 0): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT client_id, full_name, email
            FROM clients
            WHERE email = :email AND client_id != :exclude_id
        ");
        $stmt->execute([':email' => $email, ':exclude_id' => $excludeId]);
        return $stmt->fetch() ?: null;
    }

    public static function search(string $q): array {
        $term = "%{$q}%";
        $stmt = Database::pdo()->prepare("
            SELECT client_id, full_name, phone, email
            FROM clients
            WHERE full_name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3
            ORDER BY full_name ASC
            LIMIT 20
        ");
        $stmt->execute([':q1' => $term, ':q2' => $term, ':q3' => $term]);
        return $stmt->fetchAll();
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare("
            INSERT INTO clients (full_name, phone, email)
            VALUES (:full_name, :phone, :email)
        ");
        $stmt->execute([
            ':full_name' => $d['full_name'],
            ':phone'     => $d['phone'],
            ':email'     => $d['email'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare("
            UPDATE clients
            SET full_name = :full_name,
                phone     = :phone,
                email     = :email
            WHERE client_id = :id
        ");
        $stmt->execute([
            ':id'        => $id,
            ':full_name' => $d['full_name'],
            ':phone'     => $d['phone'],
            ':email'     => $d['email'],
        ]);
        return $stmt->rowCount();
    }

    public static function delete(int $id): int {
        $stmt = Database::pdo()->prepare("DELETE FROM clients WHERE client_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public static function listForSelect(): array {
        $stmt = Database::pdo()->query("
            SELECT client_id, full_name, phone, email,
                   CONCAT(full_name, ' (', phone, ')') AS label
            FROM clients
            ORDER BY full_name ASC
        ");
        return $stmt->fetchAll();
    }

    public static function counts(): array {
        $stmt = Database::pdo()->query("
            SELECT COUNT(*) AS total FROM clients
        ");
        $res = $stmt->fetch();
        return [
            'total' => (int)($res['total'] ?? 0),
        ];
    }
}
