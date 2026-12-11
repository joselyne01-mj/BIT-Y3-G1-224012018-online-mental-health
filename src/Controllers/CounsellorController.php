<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Counsellor;
use App\Services\CounsellorValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
use PDOException;

final class CounsellorController {
    private const BASE = '/online-mental-health/public';

    public function index(): void {
        Auth::requireAuth();

        $myCounsellorId = (!Auth::isAdmin() && Auth::isCounsellor()) ? Auth::counsellorId() : null;
        $myProfile      = $myCounsellorId ? Counsellor::find($myCounsellorId) : null;

        $editId  = (int)($_GET['edit'] ?? 0);
        
        // If counsellor is logged in and requested edit, or wants to edit their profile
        if (!Auth::isAdmin() && Auth::isCounsellor()) {
            $editing = $myProfile;
        } else {
            $editing = $editId ? Counsellor::find($editId) : null;
        }

        View::render('counsellors/index', [
            'title'          => 'Counsellors Directory — MindCare Support',
            'baseUrl'        => self::BASE,
            'flash'          => Flash::get(),
            'errors'         => Flash::errors(),
            'old'            => Flash::old(),
            'editing'        => $editing,
            'myProfile'      => $myProfile,
            'myCounsellorId' => $myCounsellorId,
            'counsellors'    => Counsellor::all(),
            'counts'         => Counsellor::counts(),
        ]);
    }

    public function save(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/counsellors');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/counsellors', true, 303);
            exit;
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        // If counsellor (not admin), they can ONLY update their own profile
        if (!Auth::isAdmin() && Auth::isCounsellor()) {
            $myId = Auth::counsellorId();
            if ($id <= 0 || $id !== $myId) {
                Flash::set('error', 'You can only edit your own practitioner profile.');
                header('Location: ' . self::BASE . '/counsellors', true, 303);
                exit;
            }
            // Enforce matching logged-in user email
            $_POST['email'] = Auth::user()['email'] ?? '';
        }

        [$data, $errors] = CounsellorValidator::validate($_POST, $id);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            $redirectUrl = self::BASE . '/counsellors' . ($id ? "?edit={$id}" : '');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        try {
            if ($id > 0) {
                $changed = Counsellor::update($id, $data);
                Flash::set(
                    $changed ? 'success' : 'info',
                    $changed ? "Profile for '{$data['full_name']}' updated successfully." : 'No changes were made.'
                );
            } else {
                $newId = Counsellor::create($data);
                Flash::set('success', "Counsellor '{$data['full_name']}' added to directory.");
            }
        } catch (PDOException $e) {
            Flash::set('error', 'Database error: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/counsellors', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireRole('admin', self::BASE . '/counsellors');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $removed = $id > 0 ? Counsellor::delete($id) : 0;
            Flash::set(
                $removed ? 'success' : 'error',
                $removed ? 'Counsellor removed from directory.' : 'Counsellor not found.'
            );
        } catch (PDOException $e) {
            Flash::set('error', 'Cannot delete this counsellor: they have scheduled or recorded therapy sessions.');
        }

        header('Location: ' . self::BASE . '/counsellors', true, 303);
        exit;
    }
}
