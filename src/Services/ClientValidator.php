<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\Client;

final class ClientValidator {

    public static function validate(array $in, int $id = 0): array {
        $fullName = trim((string)($in['full_name'] ?? ''));
        $phone    = trim((string)($in['phone'] ?? ''));
        $email    = trim((string)($in['email'] ?? ''));

        $errors = [];

        if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Full name must be between 3 and 100 characters.';
        }

        if (mb_strlen($phone) < 6 || mb_strlen($phone) > 20) {
            $errors['phone'] = 'Please enter a valid phone number (at least 6 digits).';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        } elseif (Client::findByEmail($email, $id)) {
            $errors['email'] = 'This email is already registered for another client.';
        }

        $data = [
            'full_name' => $fullName,
            'phone'     => $phone,
            'email'     => strtolower($email),
        ];

        return [$data, $errors];
    }
}
