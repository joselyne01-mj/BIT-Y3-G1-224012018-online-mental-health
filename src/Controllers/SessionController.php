<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\TherapySession;
use App\Models\Counsellor;
use App\Models\Client;
use App\Services\SessionValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
use PDOException;

final class SessionController {
    private const BASE = '/online-mental-health/public';

    public function index(): void {
        Auth::requireAuth();

        $statusFilter = isset($_GET['status']) && in_array($_GET['status'], ['Scheduled', 'Completed', 'Cancelled'], true)
            ? $_GET['status']
            : null;

        $clientId     = Auth::isClient() ? Auth::clientId() : null;
        $counsellorId = (!Auth::isAdmin() && Auth::isCounsellor()) ? Auth::counsellorId() : null;

        $editId  = (int)($_GET['edit'] ?? 0);
        $editing = $editId ? TherapySession::find($editId) : null;

        // Prevent client from editing someone else's session
        if ($editing && Auth::isClient() && (int)$editing['client_id'] !== $clientId) {
            $editing = null;
        }

        View::render('sessions/index', [
            'title'        => 'Therapy Sessions — MindCare Support',
            'baseUrl'      => self::BASE,
            'flash'        => Flash::get(),
            'errors'       => Flash::errors(),
            'old'          => Flash::old(),
            'editing'      => $editing,
            'sessions'     => TherapySession::all($statusFilter, $clientId, $counsellorId),
            'counts'       => TherapySession::counts($clientId, $counsellorId),
            'counsellors'  => Counsellor::listForSelect(),
            'clients'      => Client::listForSelect(),
            'statusFilter' => $statusFilter,
            'isClient'       => Auth::isClient(),
            'myClientId'     => $clientId,
            'isCounsellor'   => Auth::isCounsellor() && !Auth::isAdmin(),
            'myCounsellorId' => $counsellorId,
        ]);
    }

    public function save(): void {
        Auth::requireAuth();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        // If logged in as client, enforce booking as themselves
        if (Auth::isClient()) {
            $myClientId = Auth::clientId();
            if ($myClientId) {
                $_POST['client_id'] = $myClientId;
            }
        }

        [$data, $errors] = SessionValidator::validate($_POST);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            $redirectUrl = self::BASE . '/sessions' . ($id ? "?edit={$id}" : '');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        // If editing as client, ensure it's their own session
        if ($id > 0 && Auth::isClient()) {
            $existing = TherapySession::find($id);
            if (!$existing || (int)$existing['client_id'] !== Auth::clientId()) {
                Flash::set('error', 'You cannot modify a session that does not belong to you.');
                header('Location: ' . self::BASE . '/sessions', true, 303);
                exit;
            }
        }

        try {
            if ($id > 0) {
                $changed = TherapySession::update($id, $data);
                Flash::set(
                    $changed ? 'success' : 'info',
                    $changed ? "Therapy Session #{$id} updated successfully." : 'No changes were made to the session.'
                );
            } else {
                $newId = TherapySession::create($data);
                Flash::set('success', "Therapy Session #{$newId} scheduled successfully!");
            }
        } catch (PDOException $e) {
            Flash::set('error', 'Database error: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/sessions', true, 303);
        exit;
    }

    public function updateNotes(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id    = (int)($_POST['id'] ?? 0);
        $notes = trim((string)($_POST['notes'] ?? ''));

        if ($id <= 0) {
            Flash::set('error', 'Invalid session ID for notes update.');
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        }

        // If counsellor, make sure session belongs to them
        if (!Auth::isAdmin() && Auth::isCounsellor()) {
            $sess = TherapySession::find($id);
            if (!$sess || (int)$sess['counsellor_id'] !== Auth::counsellorId()) {
                Flash::set('error', 'You can only record notes for your own assigned sessions.');
                header('Location: ' . self::BASE . '/sessions', true, 303);
                exit;
            }
        }

        try {
            TherapySession::updateNotes($id, $notes);
            Flash::set('success', "Clinical notes for session #{$id} saved successfully.");
        } catch (PDOException $e) {
            Flash::set('error', 'Could not update notes: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/sessions', true, 303);
        exit;
    }

    public function updateStatus(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id     = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'Scheduled'));

        $valid = ['Scheduled', 'Completed', 'Cancelled'];
        if (!in_array($status, $valid, true) || $id <= 0) {
            Flash::set('error', 'Invalid status update request.');
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        }

        // If counsellor, make sure session belongs to them
        if (!Auth::isAdmin() && Auth::isCounsellor()) {
            $sess = TherapySession::find($id);
            if (!$sess || (int)$sess['counsellor_id'] !== Auth::counsellorId()) {
                Flash::set('error', 'You can only confirm or update sessions assigned to your caseload.');
                header('Location: ' . self::BASE . '/sessions', true, 303);
                exit;
            }
        }

        try {
            TherapySession::updateStatus($id, $status);
            $actionWord = $status === 'Scheduled' ? 'confirmed' : ($status === 'Completed' ? 'marked as completed' : 'cancelled');
            Flash::set('success', "Therapy Session #{$id} has been {$actionWord} successfully!");
        } catch (PDOException $e) {
            Flash::set('error', 'Could not update session status: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/sessions', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireAuth();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        // If client, ensure they can only cancel/delete their own session
        if (Auth::isClient()) {
            $sess = TherapySession::find($id);
            if (!$sess || (int)$sess['client_id'] !== Auth::clientId()) {
                Flash::set('error', 'You can only cancel your own therapy sessions.');
                header('Location: ' . self::BASE . '/sessions', true, 303);
                exit;
            }
        }

        try {
            $removed = $id > 0 ? TherapySession::delete($id) : 0;
            Flash::set(
                $removed ? 'success' : 'error',
                $removed ? 'Therapy session deleted successfully.' : 'Session not found.'
            );
        } catch (PDOException $e) {
            Flash::set('error', 'Cannot delete session: database constraint error.');
        }

        header('Location: ' . self::BASE . '/sessions', true, 303);
        exit;
    }
}
