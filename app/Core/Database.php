<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Core;

use PDO;

class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(string $path): PDO
    {
        if (self::$instance === null) {
            $dir = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $isNew = !file_exists($path);

            self::$instance = new PDO("sqlite:{$path}", null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            self::$instance->exec('PRAGMA journal_mode=WAL');
            self::$instance->exec('PRAGMA foreign_keys=ON');

            self::migrate(self::$instance);
            if ($isNew) {
                self::seed(self::$instance);
            }
        }

        return self::$instance;
    }

    private static function migrate(PDO $db): void
    {
        $db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS pages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                body TEXT DEFAULT '',
                meta_title TEXT DEFAULT '',
                meta_description TEXT DEFAULT '',
                status TEXT DEFAULT 'draft' CHECK(status IN ('draft', 'published')),
                sort_order INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS settings (
                key TEXT PRIMARY KEY,
                value TEXT
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS login_attempts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip_address TEXT NOT NULL,
                attempted_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    private static function seed(PDO $db): void
    {
        $hash = password_hash('admin', PASSWORD_BCRYPT);
        $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
            ->execute(['admin', $hash]);

        $defaults = [
            'site_title' => 'Fizl3',
            'site_description' => 'A Fizl3 Site',
        ];

        $stmt = $db->prepare("INSERT INTO settings (key, value) VALUES (?, ?)");
        foreach ($defaults as $key => $value) {
            $stmt->execute([$key, $value]);
        }

        $db->prepare("INSERT INTO pages (title, slug, body, status) VALUES (?, ?, ?, ?)")
            ->execute([
                'Home',
                'home',
                '<h1>Welcome to Fizl3</h1><p>Your site is ready.</p>',
                'published',
            ]);
    }
}
