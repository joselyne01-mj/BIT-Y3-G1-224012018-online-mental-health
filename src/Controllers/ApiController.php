<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\TherapySession;
use App\Models\Counsellor;
use App\Models\Client;
use App\Services\SessionValidator;
use App\Support\Csrf;
use App\Support\View;
use Exception;

final class ApiController {

    public function searchSessions(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $clientId     = \App\Support\Auth::isClient() ? \App\Support\Auth::clientId() : null;
        $counsellorId = (!\App\Support\Auth::isAdmin() && \App\Support\Auth::isCounsellor()) ? \App\Support\Auth::counsellorId() : null;
        $results = TherapySession::search($q, $clientId, $counsellorId);
        View::json([
            'query'   => $q,
            'count'   => count($results),
            'results' => $results,
        ]);
    }

    public function searchCounsellors(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $results = Counsellor::search($q);
        View::json([
            'query'   => $q,
            'count'   => count($results),
            'results' => $results,
        ]);
    }

    public function searchClients(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $results = Client::search($q);
        View::json([
            'query'   => $q,
            'count'   => count($results),
            'results' => $results,
        ]);
    }

    public function getSessionNotes(): void {
        $id = (int)($_GET['id'] ?? 0);
        $session = TherapySession::find($id);

        if (!$session) {
            View::json(['error' => 'Session not found'], 404);
        }

        View::json([
            'session_id'      => $session['session_id'],
            'counsellor_name' => $session['counsellor_name'],
            'client_name'     => $session['client_name'],
            'session_date'    => $session['session_date'],
            'status'          => $session['status'],
            'mode'            => $session['mode'],
            'notes'           => $session['notes'] ?? '',
        ]);
    }

    public function quickBook(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            View::json(['error' => 'POST method required'], 405);
        }

        // Support JSON body or form-data
        $input = $_POST;
        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $json = json_decode($raw, true);
            if (is_array($json)) {
                $input = array_merge($input, $json);
            }
        }

        $token = $input['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!Csrf::verify($token)) {
            View::json(['error' => 'CSRF verification failed'], 403);
        }

        // If client name & phone are provided instead of client_id, find or auto-create client!
        if (empty($input['client_id']) && !empty($input['client_name']) && !empty($input['client_email'])) {
            $existing = Client::findByEmail($input['client_email']);
            if ($existing) {
                $input['client_id'] = $existing['client_id'];
            } else {
                $clientId = Client::create([
                    'full_name' => trim((string)$input['client_name']),
                    'phone'     => trim((string)($input['client_phone'] ?? '0780000000')),
                    'email'     => strtolower(trim((string)$input['client_email'])),
                ]);
                $input['client_id'] = $clientId;
            }
        }

        [$data, $errors] = SessionValidator::validate($input);

        if ($errors) {
            View::json(['errors' => $errors], 422);
        }

        try {
            $sessionId = TherapySession::create($data);
            View::json([
                'success'    => true,
                'session_id' => $sessionId,
                'message'    => "Therapy session #{$sessionId} successfully scheduled!",
            ], 201);
        } catch (Exception $e) {
            View::json(['error' => 'Booking failed: ' . $e->getMessage()], 500);
        }
    }
}
