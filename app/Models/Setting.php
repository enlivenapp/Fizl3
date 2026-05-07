<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Models;

use PDO;

class Setting
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function get(string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare("SELECT value FROM settings WHERE key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    }

    public function set(string $key, string $value): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO settings (key, value) VALUES (?, ?)
            ON CONFLICT(key) DO UPDATE SET value = excluded.value
        ");
        $stmt->execute([$key, $value]);
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT key, value FROM settings ORDER BY key");
        $results = [];
        foreach ($stmt->fetchAll() as $row) {
            $results[$row['key']] = $row['value'];
        }
        return $results;
    }

    public function setMany(array $data): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO settings (key, value) VALUES (?, ?)
            ON CONFLICT(key) DO UPDATE SET value = excluded.value
        ");
        foreach ($data as $key => $value) {
            $stmt->execute([$key, $value]);
        }
    }
}
