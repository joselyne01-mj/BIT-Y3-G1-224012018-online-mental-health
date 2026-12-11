<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Client;
use App\Services\ClientValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
use PDOException;

final class ClientController {
    private const BASE = '/online-mental-health/public';

    public function index(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/sessions');

        $editId  = (int)($_GET['edit'] ?? 0);
        $editing = $editId ? Client::find($editId) : null;

        View::render('clients/index', [
            'title'   => 'Clients Directory — MindCare Support',
            'baseUrl' => self::BASE,
            'flash'   => Flash::get(),
            'errors'  => Flash::errors(),
            'old'     => Flash::old(),
            'editing' => $editing,
            'clients' => Client::all(),
            'counts'  => Client::counts(),
        ]);
    }

    public function save(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/clients', true, 303);
            exit;
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);
        [$data, $errors] = ClientValidator::validate($_POST, $id);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            $redirectUrl = self::BASE . '/clients' . ($id ? "?edit={$id}" : '');
            header('Location: ' . $redirectUrl, true, 303);
            exit;
        }

        try {
            if ($id > 0) {
                $changed = Client::update($id, $data);
                Flash::set(
                    $changed ? 'success' : 'info',
                    $changed ? "Client '{$data['full_name']}' updated successfully." : 'No changes were made.'
                );
            } else {
                $newId = Client::create($data);
                Flash::set('success', "Client '{$data['full_name']}' registered successfully.");
            }
        } catch (PDOException $e) {
            Flash::set('error', 'Database error: ' . $e->getMessage());
        }

        header('Location: ' . self::BASE . '/clients', true, 303);
        exit;
    }

    public function delete(): void {
        Auth::requireRole(['admin', 'counsellor'], self::BASE . '/sessions');

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            exit('POST required');
        }

        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $removed = $id > 0 ? Client::delete($id) : 0;
            Flash::set(
                $removed ? 'success' : 'error',
                $removed ? 'Client removed.' : 'Client not found.'
            );
        } catch (PDOException $e) {
            Flash::set('error', 'Cannot delete this client: linked therapy sessions exist in the system.');
        }

        header('Location: ' . self::BASE . '/clients', true, 303);
        exit;
    }
}
