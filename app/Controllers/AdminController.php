<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/Fizl3/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Controllers;

use Flight;

class AdminController
{
    private const VALID_STATUSES = ['draft', 'published'];

    public function dashboard(): void
    {
        $pages = Flight::get('pageModel')->all();
        $published = array_filter($pages, fn($p) => $p['status'] === 'published');
        $drafts = array_filter($pages, fn($p) => $p['status'] === 'draft');

        $viewPath = Flight::get('config')['views']['admin'];
        Flight::vision($viewPath . '/dashboard.tpl', [
            'total_pages' => count($pages),
            'published_count' => count($published),
            'draft_count' => count($drafts),
            'active_nav' => 'dashboard',
        ], $viewPath . '/');
    }

    public function pages(): void
    {
        $pages = Flight::get('pageModel')->all();

        $viewPath = Flight::get('config')['views']['admin'];
        Flight::vision($viewPath . '/pages/index.tpl', [
            'pages' => $pages,
            'active_nav' => 'pages',
        ], $viewPath . '/');
    }

    public function createPage(): void
    {
        $viewPath = Flight::get('config')['views']['admin'];
        Flight::vision($viewPath . '/pages/editor.tpl', [
            'page' => null,
            'editing' => false,
            'active_nav' => 'pages',
        ], $viewPath . '/');
    }

    public function storePage(): void
    {
        Flight::validateCsrf();

        $data = $this->pageInput();
        $error = $this->validatePageInput($data);
        if ($error !== null) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $error];
            Flight::redirect('/admin/pages/create');
            return;
        }

        if (Flight::get('pageModel')->slugExists($data['slug'])) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'That slug is already in use.'];
            Flight::redirect('/admin/pages/create');
            return;
        }

        Flight::get('pageModel')->create($data);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Page created.'];
        Flight::redirect('/admin/pages');
    }

    public function editPage(int $id): void
    {
        $page = Flight::get('pageModel')->find($id);
        if (!$page) {
            Flight::halt(404, 'Page not found');
            return;
        }

        $viewPath = Flight::get('config')['views']['admin'];
        Flight::vision($viewPath . '/pages/editor.tpl', [
            'page' => $page,
            'editing' => true,
            'active_nav' => 'pages',
        ], $viewPath . '/');
    }

    public function updatePage(int $id): void
    {
        Flight::validateCsrf();

        $page = Flight::get('pageModel')->find($id);
        if (!$page) {
            Flight::halt(404, 'Page not found');
            return;
        }

        $data = $this->pageInput();
        $error = $this->validatePageInput($data);
        if ($error !== null) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $error];
            Flight::redirect('/admin/pages/' . $id . '/edit');
            return;
        }

        if (Flight::get('pageModel')->slugExists($data['slug'], $id)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'That slug is already in use.'];
            Flight::redirect('/admin/pages/' . $id . '/edit');
            return;
        }

        Flight::get('pageModel')->update($id, $data);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Page updated.'];
        Flight::redirect('/admin/pages');
    }

    public function deletePage(int $id): void
    {
        Flight::validateCsrf();

        Flight::get('pageModel')->delete($id);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Page deleted.'];
        Flight::redirect('/admin/pages');
    }

    public function settings(): void
    {
        $viewPath = Flight::get('config')['views']['admin'];
        Flight::vision($viewPath . '/settings.tpl', [
            'active_nav' => 'settings',
        ], $viewPath . '/');
    }

    public function saveSettings(): void
    {
        Flight::validateCsrf();

        $passwordError = $this->validatePasswordChange();
        if ($passwordError !== null) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => $passwordError];
            Flight::redirect('/admin/settings');
            return;
        }

        Flight::get('settingModel')->setMany([
            'site_title' => trim($_POST['site_title'] ?? ''),
            'site_description' => trim($_POST['site_description'] ?? ''),
        ]);

        if (!empty($_POST['new_password'])) {
            Flight::get('auth')->updatePassword($_POST['new_password']);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Settings saved.'];
        Flight::redirect('/admin/settings');
    }

    private function pageInput(): array
    {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? '', '/'),
            'body' => $_POST['body'] ?? '',
            'meta_title' => trim($_POST['meta_title'] ?? ''),
            'meta_description' => trim($_POST['meta_description'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];
    }

    private function validatePageInput(array $data): ?string
    {
        if ($data['title'] === '') {
            return 'Title is required.';
        }

        if ($data['slug'] === '') {
            return 'Slug is required.';
        }

        if (!preg_match('#^[a-z0-9]+(?:[/-][a-z0-9]+)*$#', $data['slug'])) {
            return 'Slug may only contain lowercase letters, numbers, dashes, and forward slashes.';
        }

        if (!in_array($data['status'], self::VALID_STATUSES, true)) {
            return 'Invalid page status selected.';
        }

        return null;
    }

    private function validatePasswordChange(): ?string
    {
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if ($newPassword === '' && $confirmPassword === '') {
            return null;
        }

        if (strlen($newPassword) < 8) {
            return 'New password must be at least 8 characters long.';
        }

        if ($newPassword !== $confirmPassword) {
            return 'New password and confirmation do not match.';
        }

        return null;
    }
}
