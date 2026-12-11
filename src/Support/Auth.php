<?php
declare(strict_types=1);
namespace App\Support;

final class Auth {
    private const SESSION_USER = 'auth_user';

    private static function boot(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $user): void {
        self::boot();
        // Prevent session fixation attacks
        if (!headers_sent()) {
            session_regenerate_id(true);
        }
        $_SESSION[self::SESSION_USER] = [
            'user_id'  => (int)$user['user_id'],
            'username' => (string)$user['username'],
            'email'    => (string)$user['email'],
            'role'     => (string)$user['role'],
        ];
    }

    public static function logout(): void {
        self::boot();
        unset($_SESSION[self::SESSION_USER]);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function check(): bool {
        self::boot();
        return !empty($_SESSION[self::SESSION_USER]['user_id']);
    }

    public static function user(): ?array {
        self::boot();
        return $_SESSION[self::SESSION_USER] ?? null;
    }

    public static function id(): ?int {
        self::boot();
        return $_SESSION[self::SESSION_USER]['user_id'] ?? null;
    }

    public static function username(): string {
        self::boot();
        return $_SESSION[self::SESSION_USER]['username'] ?? 'Guest';
    }

    public static function role(): string {
        self::boot();
        return $_SESSION[self::SESSION_USER]['role'] ?? 'guest';
    }

    public static function isAdmin(): bool {
        return self::role() === 'admin';
    }

    public static function isCounsellor(): bool {
        return in_array(self::role(), ['counsellor', 'admin'], true);
    }

    public static function isClient(): bool {
        return self::role() === 'client';
    }

    public static function clientId(): ?int {
        self::boot();
        $email = $_SESSION[self::SESSION_USER]['email'] ?? '';
        if (empty($email)) return null;

        $client = \App\Models\Client::findByEmail($email);
        if ($client) {
            return (int)$client['client_id'];
        }

        // Auto-create client profile for registered client user if missing
        if (self::isClient()) {
            $username = self::username();
            $newId = \App\Models\Client::create([
                'full_name' => ucwords(str_replace(['.', '_'], ' ', $username)),
                'phone'     => '+250 788 000 000',
                'email'     => $email,
            ]);
            return $newId > 0 ? $newId : null;
        }

        return null;
    }

    public static function counsellorId(): ?int {
        self::boot();
        $email = trim(strtolower($_SESSION[self::SESSION_USER]['email'] ?? ''));
        if (empty($email)) return null;

        $counsellor = \App\Models\Counsellor::findByEmail($email);
        if ($counsellor) {
            return (int)$counsellor['counsellor_id'];
        }

        // Auto-create counsellor profile for registered counsellor user if missing
        if (self::role() === 'counsellor') {
            $username = self::username();
            $newId = \App\Models\Counsellor::create([
                'full_name'      => 'Dr. ' . ucwords(str_replace(['.', '_'], ' ', $username)),
                'specialization' => 'General Counseling & Mental Wellness',
                'email'          => $email,
            ]);
            return $newId > 0 ? $newId : null;
        }

        return null;
    }

    public static function requireAuth(string $redirect = '/online-mental-health/public/login'): void {
        if (!self::check()) {
            Flash::set('info', 'Please log in to access this page.');
            header("Location: {$redirect}", true, 303);
            exit;
        }
    }

    public static function requireRole(array|string $roles, string $redirect = '/online-mental-health/public/'): void {
        self::requireAuth();
        $allowed = is_array($roles) ? $roles : [$roles];
        if (!in_array(self::role(), $allowed, true)) {
            Flash::set('error', 'You do not have permission to perform this action.');
            header("Location: {$redirect}", true, 303);
            exit;
        }
    }
}
