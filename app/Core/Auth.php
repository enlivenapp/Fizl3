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

class Auth
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function attempt(string $username, string $password): bool
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }

        return false;
    }

    public function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }

        $stmt = $this->db->prepare("SELECT id, username, created_at FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }

    public function logout(): void
    {
        session_destroy();
        $_SESSION = [];
    }

    public function isRateLimited(string $ip): array
    {
        $this->cleanupOldAttempts();

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND attempted_at > datetime('now', '-30 minutes')"
        );
        $stmt->execute([$ip]);
        $count = (int) $stmt->fetchColumn();

        if ($count >= 10) {
            $stmt = $this->db->prepare(
                "SELECT MIN(attempted_at) FROM login_attempts WHERE ip_address = ? AND attempted_at > datetime('now', '-30 minutes')"
            );
            $stmt->execute([$ip]);
            $oldest = $stmt->fetchColumn();
            $unlockTime = strtotime($oldest) + 1800;
            $remaining = max(0, $unlockTime - time());

            return ['limited' => true, 'remaining_minutes' => (int) ceil($remaining / 60)];
        }

        return ['limited' => false, 'remaining_minutes' => 0];
    }

    public function recordFailedAttempt(string $ip): void
    {
        $stmt = $this->db->prepare("INSERT INTO login_attempts (ip_address) VALUES (?)");
        $stmt->execute([$ip]);
    }

    public function clearAttempts(string $ip): void
    {
        $stmt = $this->db->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
        $stmt->execute([$ip]);
    }

    private function cleanupOldAttempts(): void
    {
        $this->db->exec("DELETE FROM login_attempts WHERE attempted_at < datetime('now', '-30 minutes')");
    }

    public function updatePassword(string $password): bool
    {
        if (!$this->check()) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE users SET password = ?, updated_at = datetime('now') WHERE id = ?");
        return $stmt->execute([$hash, $_SESSION['user_id']]);
    }
}
