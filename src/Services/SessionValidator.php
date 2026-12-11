<?php
declare(strict_types=1);
namespace App\Services;

use App\Models\Counsellor;
use App\Models\Client;
use DateTime;

final class SessionValidator {

    public static function validate(array $in): array {
        $counsellorId = (int)($in['counsellor_id'] ?? 0);
        $clientId     = (int)($in['client_id'] ?? 0);
        $sessionDate  = trim((string)($in['session_date'] ?? ''));
        $mode         = trim((string)($in['mode'] ?? 'Online Video'));
        $status       = trim((string)($in['status'] ?? 'Scheduled'));
        $notes        = trim((string)($in['notes'] ?? ''));

        $errors = [];

        if ($counsellorId <= 0 || !Counsellor::find($counsellorId)) {
            $errors['counsellor_id'] = 'Please select a valid counsellor.';
        }

        if ($clientId <= 0 || !Client::find($clientId)) {
            $errors['client_id'] = 'Please select a valid client.';
        }

        if ($sessionDate === '') {
            $errors['session_date'] = 'Session date and time are required.';
        } else {
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $sessionDate) 
               ?: DateTime::createFromFormat('Y-m-d H:i:s', $sessionDate)
               ?: DateTime::createFromFormat('Y-m-d H:i', $sessionDate);
            if (!$dt) {
                $errors['session_date'] = 'Invalid date and time format.';
            } else {
                $sessionDate = $dt->format('Y-m-d H:i:s');
            }
        }

        $validModes = ['Online Video', 'In-Person', 'Phone Call', 'Live Chat'];
        if (!in_array($mode, $validModes, true)) {
            $errors['mode'] = 'Invalid session mode selected.';
        }

        $validStatuses = ['Scheduled', 'Completed', 'Cancelled'];
        if (!in_array($status, $validStatuses, true)) {
            $errors['status'] = 'Invalid session status selected.';
        }

        $data = [
            'counsellor_id' => $counsellorId,
            'client_id'     => $clientId,
            'session_date'  => $sessionDate,
            'mode'          => $mode,
            'status'        => $status,
            'notes'         => $notes !== '' ? $notes : null,
        ];

        return [$data, $errors];
    }
}
