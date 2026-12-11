<?php
declare(strict_types=1);
namespace App\Support;

final class Flash {
    private static function boot(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $type, string $message): void {
        self::boot();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function get(): ?array {
        self::boot();
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }

    public static function setOld(array $input): void {
        self::boot();
        // Remove sensitive fields before flashing
        unset($input['password'], $input['password_confirmation'], $input['csrf_token']);
        $_SESSION['old'] = $input;
    }

    public static function old(): array {
        self::boot();
        $o = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        return $o;
    }

    public static function setErrors(array $errors): void {
        self::boot();
        $_SESSION['errors'] = $errors;
    }

    public static function errors(): array {
        self::boot();
        $e = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        return $e;
    }
}
