<?php
declare(strict_types=1);
namespace App\Models;

use App\Config\Database;
use PDO;

final class TherapySession {

    public static function all(?string $status = null, ?int $clientId = null, ?int $counsellorId = null): array {
        $sql = "
            SELECT s.session_id, s.session_date, s.mode, s.status, s.notes, s.created_at, s.updated_at,
                   s.counsellor_id, c.full_name AS counsellor_name, c.specialization, c.email AS counsellor_email,
                   s.client_id, cl.full_name AS client_name, cl.phone AS client_phone, cl.email AS client_email
            FROM sessions s
            JOIN counsellors c  ON c.counsellor_id = s.counsellor_id
            JOIN clients     cl ON cl.client_id    = s.client_id
            WHERE 1=1
        ";
        $params = [];

        if ($status !== null && in_array($status, ['Scheduled', 'Completed', 'Cancelled'], true)) {
            $sql .= " AND s.status = :status";
            $params[':status'] = $status;
        }

        if ($clientId !== null) {
            $sql .= " AND s.client_id = :client_id";
            $params[':client_id'] = $clientId;
        }

        if ($counsellorId !== null) {
            $sql .= " AND s.counsellor_id = :counsellor_id";
            $params[':counsellor_id'] = $counsellorId;
        }

        $sql .= " ORDER BY s.session_date DESC";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = Database::pdo()->prepare("
            SELECT s.session_id, s.session_date, s.mode, s.status, s.notes, s.created_at, s.updated_at,
                   s.counsellor_id, c.full_name AS counsellor_name, c.specialization, c.email AS counsellor_email,
                   s.client_id, cl.full_name AS client_name, cl.phone AS client_phone, cl.email AS client_email
            FROM sessions s
            JOIN counsellors c  ON c.counsellor_id = s.counsellor_id
            JOIN clients     cl ON cl.client_id    = s.client_id
            WHERE s.session_id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function search(string $q, ?int $clientId = null, ?int $counsellorId = null): array {
        $term = "%{$q}%";
        $sql = "
            SELECT s.session_id, s.session_date, s.mode, s.status, s.notes,
                   c.full_name AS counsellor_name, c.specialization,
                   cl.full_name AS client_name, cl.phone AS client_phone, cl.email AS client_email
            FROM sessions s
            JOIN counsellors c  ON c.counsellor_id = s.counsellor_id
            JOIN clients     cl ON cl.client_id    = s.client_id
            WHERE (c.full_name LIKE :q1 
               OR cl.full_name LIKE :q2 
               OR s.mode LIKE :q3 
               OR s.status LIKE :q4
               OR s.notes LIKE :q5)
        ";
        $params = [
            ':q1' => $term,
            ':q2' => $term,
            ':q3' => $term,
            ':q4' => $term,
            ':q5' => $term,
        ];

        if ($clientId !== null) {
            $sql .= " AND s.client_id = :client_id";
            $params[':client_id'] = $clientId;
        }

        if ($counsellorId !== null) {
            $sql .= " AND s.counsellor_id = :counsellor_id";
            $params[':counsellor_id'] = $counsellorId;
        }

        $sql .= " ORDER BY s.session_date DESC LIMIT 30";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $d): int {
        $stmt = Database::pdo()->prepare("
            INSERT INTO sessions (counsellor_id, client_id, session_date, mode, status, notes)
            VALUES (:counsellor_id, :client_id, :session_date, :mode, :status, :notes)
        ");
        $stmt->execute([
            ':counsellor_id' => $d['counsellor_id'],
            ':client_id'     => $d['client_id'],
            ':session_date'  => $d['session_date'],
            ':mode'          => $d['mode'],
            ':status'        => $d['status'],
            ':notes'         => $d['notes'] ?? null,
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): int {
        $stmt = Database::pdo()->prepare("
            UPDATE sessions
            SET counsellor_id = :counsellor_id,
                client_id     = :client_id,
                session_date  = :session_date,
                mode          = :mode,
                status        = :status,
                notes         = :notes,
                updated_at    = NOW()
            WHERE session_id = :id
        ");
        $stmt->execute([
            ':id'            => $id,
            ':counsellor_id' => $d['counsellor_id'],
            ':client_id'     => $d['client_id'],
            ':session_date'  => $d['session_date'],
            ':mode'          => $d['mode'],
            ':status'        => $d['status'],
            ':notes'         => $d['notes'] ?? null,
        ]);
        return $stmt->rowCount();
    }

    public static function updateNotes(int $id, string $notes): int {
        $stmt = Database::pdo()->prepare("
            UPDATE sessions
            SET notes      = :notes,
                updated_at = NOW()
            WHERE session_id = :id
        ");
        $stmt->execute([':id' => $id, ':notes' => $notes]);
        return $stmt->rowCount();
    }

    public static function updateStatus(int $id, string $status): int {
        $stmt = Database::pdo()->prepare("
            UPDATE sessions
            SET status     = :status,
                updated_at = NOW()
            WHERE session_id = :id
        ");
        $stmt->execute([':id' => $id, ':status' => $status]);
        return $stmt->rowCount();
    }

    public static function delete(int $id): int {
        $stmt = Database::pdo()->prepare("DELETE FROM sessions WHERE session_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }

    public static function counts(?int $clientId = null, ?int $counsellorId = null): array {
        $sql = "
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'Scheduled' THEN 1 ELSE 0 END) AS scheduled_count,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_count,
                SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled_count
            FROM sessions
            WHERE 1=1
        ";
        $params = [];

        if ($clientId !== null) {
            $sql .= " AND client_id = :client_id";
            $params[':client_id'] = $clientId;
        }

        if ($counsellorId !== null) {
            $sql .= " AND counsellor_id = :counsellor_id";
            $params[':counsellor_id'] = $counsellorId;
        }

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch();
        return [
            'total'     => (int)($res['total'] ?? 0),
            'scheduled' => (int)($res['scheduled_count'] ?? 0),
            'completed' => (int)($res['completed_count'] ?? 0),
            'cancelled' => (int)($res['cancelled_count'] ?? 0),
        ];
    }

    public static function upcoming(int $limit = 4): array {
        $stmt = Database::pdo()->prepare("
            SELECT s.session_id, s.session_date, s.mode, s.status,
                   c.full_name AS counsellor_name, c.specialization,
                   cl.full_name AS client_name
            FROM sessions s
            JOIN counsellors c  ON c.counsellor_id = s.counsellor_id
            JOIN clients     cl ON cl.client_id    = s.client_id
            WHERE s.status = 'Scheduled'
            ORDER BY s.session_date ASC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
