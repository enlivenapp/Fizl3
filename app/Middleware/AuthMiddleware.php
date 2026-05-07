<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Middleware;

class AuthMiddleware
{
    public function before(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            \Flight::redirect('/admin/login');
            return false;
        }
        return true;
    }
}
