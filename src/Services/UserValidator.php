<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\User;

final class UserValidator {

    public static function validate(array $in, int $id = 0): array {
        $username = trim((string)($in['username'] ?? ''));
        $email    = trim((string)($in['email'] ?? ''));
        $role     = trim((string)($in['role'] ?? 'client'));
        $password = (string)($in['password'] ?? '');

        $errors = [];

        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $errors['username'] = 'Username may only contain letters, numbers, underscores, and dashes.';
        } else {
            $existing = User::findByUsername($username);
            if ($existing && (int)$existing['user_id'] !== $id) {
                $errors['username'] = 'This username is already taken.';
            }
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        } else {
            $existing = User::findByEmail($email);
            if ($existing && (int)$existing['user_id'] !== $id) {
                $errors['email'] = 'This email is already in use.';
            }
        }

        if (!in_array($role, ['admin', 'counsellor', 'client'], true)) {
            $errors['role'] = 'Invalid role selected.';
        }

        $data = [
            'username' => $username,
            'email'    => strtolower($email),
            'role'     => $role,
        ];

        if ($id === 0 || $password !== '') {
            if (strlen($password) < 6) {
                $errors['password'] = 'Password must be at least 6 characters.';
            } else {
                $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
        }

        return [$data, $errors];
    }
}
