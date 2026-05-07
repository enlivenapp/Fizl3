<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Controllers;

use Flight;

class AuthController
{
    public function showLogin(): void
    {
        if (Flight::get('auth')->check()) {
            Flight::redirect('/admin');
            return;
        }

        $viewPath = Flight::get('config')['views']['admin'];
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        Flight::vision($viewPath . '/login.tpl', [
            'error' => $error,
        ], $viewPath . '/');
    }

    public function login(): void
    {
        Flight::validateCsrf();

        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $auth = Flight::get('auth');

        $rateCheck = $auth->isRateLimited($ip);
        if ($rateCheck['limited']) {
            $_SESSION['login_error'] = 'Too many login attempts. Try again in ' . $rateCheck['remaining_minutes'] . ' minutes.';
            Flight::redirect('/admin/login');
            return;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($auth->attempt($username, $password)) {
            $auth->clearAttempts($ip);
            Flight::redirect('/admin');
        } else {
            $auth->recordFailedAttempt($ip);
            $_SESSION['login_error'] = 'Invalid username or password.';
            Flight::redirect('/admin/login');
        }
    }

    public function logout(): void
    {
        Flight::get('auth')->logout();
        Flight::redirect('/admin/login');
    }
}
