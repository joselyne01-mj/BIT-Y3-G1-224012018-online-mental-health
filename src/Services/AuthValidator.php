<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\User;

final class AuthValidator {

    public static function validateRegister(array $in): array {
        $username = trim((string)($in['username'] ?? ''));
        $email    = trim((string)($in['email'] ?? ''));
        $password = (string)($in['password'] ?? '');
        $confirm  = (string)($in['password_confirmation'] ?? '');
        $role     = (string)($in['role'] ?? 'client');

        $errors = [];

        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors['username'] = 'Username must be between 3 and 50 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]+$/', $username)) {
            $errors['username'] = 'Username may only contain letters, numbers, underscores, and dashes.';
        } elseif (User::findByUsername($username)) {
            $errors['username'] = 'This username is already taken.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (User::findByEmail($email)) {
            $errors['email'] = 'This email is already registered.';
        }

        if (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if ($password !== $confirm) {
            $errors['password_confirmation'] = 'Password confirmation does not match.';
        }

        if (!in_array($role, ['client', 'counsellor', 'admin'], true)) {
            $role = 'client';
        }

        $data = [
            'username'      => $username,
            'email'         => strtolower($email),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => $role,
        ];

        return [$data, $errors];
    }

    public static function validateLogin(array $in): array {
        $username = trim((string)($in['username'] ?? ''));
        $password = (string)($in['password'] ?? '');

        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Username or email is required.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        return [['username' => $username, 'password' => $password], $errors];
    }
}
