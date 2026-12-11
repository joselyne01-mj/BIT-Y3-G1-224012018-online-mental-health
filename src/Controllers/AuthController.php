<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Services\AuthValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;
use PDOException;

final class AuthController {
    private const BASE = '/online-mental-health/public';

    public function loginForm(): void {
        if (Auth::check()) {
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        }

        View::render('auth/login', [
            'title'   => 'Login — MindCare Support',
            'baseUrl' => self::BASE,
            'flash'   => Flash::get(),
            'errors'  => Flash::errors(),
            'old'     => Flash::old(),
        ]);
    }

    public function login(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/login', true, 303);
            exit;
        }

        Csrf::requireValid();

        [$data, $errors] = AuthValidator::validateLogin($_POST);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . self::BASE . '/login', true, 303);
            exit;
        }

        $user = User::findByUsername($data['username']) ?: User::findByEmail($data['username']);

        if (!$user || !password_verify($data['password'], $user['password_hash'])) {
            Flash::setErrors(['login' => 'Invalid username/email or password.']);
            Flash::setOld(['username' => $data['username']]);
            header('Location: ' . self::BASE . '/login', true, 303);
            exit;
        }

        Auth::login($user);
        Flash::set('success', "Welcome back, {$user['username']}!");

        header('Location: ' . self::BASE . '/sessions', true, 303);
        exit;
    }

    public function registerForm(): void {
        if (Auth::check()) {
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        }

        View::render('auth/register', [
            'title'   => 'Create Account — MindCare Support',
            'baseUrl' => self::BASE,
            'flash'   => Flash::get(),
            'errors'  => Flash::errors(),
            'old'     => Flash::old(),
        ]);
    }

    public function register(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . self::BASE . '/register', true, 303);
            exit;
        }

        Csrf::requireValid();

        [$data, $errors] = AuthValidator::validateRegister($_POST);

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld($_POST);
            header('Location: ' . self::BASE . '/register', true, 303);
            exit;
        }

        try {
            $newId = User::create($data);
            $user = User::find($newId);

            // If user registered as client, ensure client record also exists or can be matched
            if ($user && $data['role'] === 'client') {
                if (!Client::findByEmail($data['email'])) {
                    Client::create([
                        'full_name' => ucwords(str_replace(['.', '_'], ' ', $data['username'])),
                        'phone'     => '+250 788 000 000',
                        'email'     => $data['email'],
                    ]);
                }
            }

            // If user registered as counsellor, ensure counsellor profile exists
            if ($user && $data['role'] === 'counsellor') {
                if (!\App\Models\Counsellor::findByEmail($data['email'])) {
                    \App\Models\Counsellor::create([
                        'full_name'      => 'Dr. ' . ucwords(str_replace(['.', '_'], ' ', $data['username'])),
                        'specialization' => 'General Counseling & Mental Wellness',
                        'email'          => $data['email'],
                    ]);
                }
            }

            Auth::login($user);
            Flash::set('success', 'Your account has been created successfully!');
            header('Location: ' . self::BASE . '/sessions', true, 303);
            exit;
        } catch (PDOException $e) {
            Flash::set('error', 'Registration error: ' . $e->getMessage());
            Flash::setOld($_POST);
            header('Location: ' . self::BASE . '/register', true, 303);
            exit;
        }
    }

    public function logout(): void {
        Auth::logout();
        Flash::set('info', 'You have been safely logged out.');
        header('Location: ' . self::BASE . '/login', true, 303);
        exit;
    }
}
