<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\Counsellor;

final class CounsellorValidator {

    public static function validate(array $in, int $id = 0): array {
        $fullName       = trim((string)($in['full_name'] ?? ''));
        $specialization = trim((string)($in['specialization'] ?? ''));
        $email          = trim((string)($in['email'] ?? ''));

        $errors = [];

        if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Full name must be between 3 and 100 characters.';
        }

        if (mb_strlen($specialization) < 3 || mb_strlen($specialization) > 100) {
            $errors['specialization'] = 'Specialization must be between 3 and 100 characters.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        } elseif (Counsellor::findByEmail($email, $id)) {
            $errors['email'] = 'This email is already registered for another counsellor.';
        }

        $data = [
            'full_name'      => $fullName,
            'specialization' => $specialization,
            'email'          => strtolower($email),
        ];

        return [$data, $errors];
    }
}
