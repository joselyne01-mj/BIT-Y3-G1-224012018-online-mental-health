<?php
declare(strict_types=1);
namespace App\Support;

final class Csrf {
    private const SESSION_KEY = 'csrf_token';

    private static function boot(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Get the existing CSRF token or generate a cryptographically secure one.
     */
    public static function token(): string {
        self::boot();
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Verify submitted token against session token.
     */
    public static function verify(?string $token): bool {
        self::boot();
        $stored = $_SESSION[self::SESSION_KEY] ?? '';
        if (empty($stored) || empty($token)) {
            return false;
        }
        return hash_equals($stored, $token);
    }

    /**
     * Verify token from POST or headers, exit with 403 on failure.
     */
    public static function requireValid(): void {
        self::boot();
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::verify($token)) {
            http_response_code(403);
            if (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'CSRF verification failed. Request blocked.']);
            } else {
                exit('CSRF verification failed. Please refresh the page and try again.');
            }
            exit;
        }
    }

    /**
     * Generate HTML input field for forms.
     */
    public static function field(): string {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}
