<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;
use PDO;

final class User {

    public static function all(): array {
        $stmt = Database::pdo()->query("
            SELECT user_id, username, email, role, created_at
            FROM users
            ORDER BY created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT user_id, username, email, role, created_at
            FROM users
            WHERE user_id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByUsername(string $username): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT user_id, username, email, password_hash, role, created_at
            FROM users
            WHERE username = :username
        ");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch() ?: null;
    }

    public static function findByEmail(string $email): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT user_id, username, email, password_hash, role, created_at
            FROM users
            WHERE email = :email
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare("
            INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :password_hash, :role)
        ");
        $stmt->execute([
            ':username'      => $d['username'],
            ':email'         => $d['email'],
            ':password_hash' => $d['password_hash'],
            ':role'          => $d['role'] ?? 'client',
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $fields = [
            'username = :username',
            'email = :email',
            'role = :role',
        ];
        $params = [
            ':id'       => $id,
            ':username' => $d['username'],
            ':email'    => $d['email'],
            ':role'     => $d['role'],
        ];

        if (!empty($d['password_hash'])) {
            $fields[] = 'password_hash = :password_hash';
            $params[':password_hash'] = $d['password_hash'];
        }

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE user_id = :id";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public static function delete(int $id): int {
        $stmt = Database::pdo()->prepare("DELETE FROM users WHERE user_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public static function counts(): array {
        $stmt = Database::pdo()->query("
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) AS admin_count,
                SUM(CASE WHEN role = 'counsellor' THEN 1 ELSE 0 END) AS counsellor_count,
                SUM(CASE WHEN role = 'client' THEN 1 ELSE 0 END) AS client_count
            FROM users
        ");
        $res = $stmt->fetch();
        return [
            'total'       => (int)($res['total'] ?? 0),
            'admins'      => (int)($res['admin_count'] ?? 0),
            'counsellors' => (int)($res['counsellor_count'] ?? 0),
            'clients'     => (int)($res['client_count'] ?? 0),
        ];
    }
}
