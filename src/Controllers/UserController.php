<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\UserValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
use PDOException;

final class UserController {
    private const BASE = '/online-mental-health/public';

    public function index(): void {
        Auth::requireRole('admin', self::BASE . '/sessions');

        $editId  = (int)($_GET['edit'] ?? 0);
        $editing = $editId ? User::find($editId) : null;

        View::render('users/index', [
            'title'   => 'User Management — MindCare Support',
            'baseUrl' => self::BASE,
            'flash'   => Flash::get(),
            'errors'  => Flash::errors(),
            'old'     => Flash::old(),
            'editing' => $editing,
            'users'   => User::all(),
            'counts'  => User::counts(),
        ]);
    }

    public function save(): void {
        Auth::requireRole('admin', self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/users', true, 303);
            exit;
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);
        [$data, $errors] = UserValidator::validate($_POST, $id);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            $redirectUrl = self::BASE . '/users' . ($id ? "?edit={$id}" : '');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        try {
            if ($id > 0) {
                $changed = User::update($id, $data);
                Flash::set(
                    $changed ? 'success' : 'info',
                    $changed ? "User '{$data['username']}' updated successfully." : 'No changes were made.'
                );
            } else {
                $newId = User::create($data);
                Flash::set('success', "User '{$data['username']}' registered successfully (#{$newId}).");
            }
        } catch (PDOException $e) {
            Flash::set('error', 'Database error: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/users', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireRole('admin', self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        if ($id === Auth::id()) {
            Flash::set('error', 'You cannot delete your own active administrator account.');
            header('Location: ' . self::BASE . '/users', true, 303);
            exit;
        }

        try {
            $removed = $id > 0 ? User::delete($id) : 0;
            Flash::set(
                $removed ? 'success' : 'error',
                $removed ? 'User account deleted.' : 'User not found.'
            );
        } catch (PDOException $e) {
            Flash::set('error', 'Cannot delete user: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/users', true, 303);
        exit;
    }
}
