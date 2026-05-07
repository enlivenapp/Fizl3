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

class AdminController
{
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

        $slug = trim($_POST['slug'] ?? '', '/');

        if (Flight::get('pageModel')->slugExists($slug)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'That slug is already in use.'];
            Flight::redirect('/admin/pages/create');
            return;
        }

        Flight::get('pageModel')->create([
            'title' => $_POST['title'] ?? '',
            'slug' => $slug,
            'body' => $_POST['body'] ?? '',
            'meta_title' => $_POST['meta_title'] ?? '',
            'meta_description' => $_POST['meta_description'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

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

        $slug = trim($_POST['slug'] ?? '', '/');

        if (Flight::get('pageModel')->slugExists($slug, $id)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'That slug is already in use.'];
            Flight::redirect('/admin/pages/' . $id . '/edit');
            return;
        }

        Flight::get('pageModel')->update($id, [
            'title' => $_POST['title'] ?? '',
            'slug' => $slug,
            'body' => $_POST['body'] ?? '',
            'meta_title' => $_POST['meta_title'] ?? '',
            'meta_description' => $_POST['meta_description'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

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

        Flight::get('settingModel')->setMany([
            'site_title' => $_POST['site_title'] ?? '',
            'site_description' => $_POST['site_description'] ?? '',
        ]);

        if (!empty($_POST['new_password'])) {
            Flight::get('auth')->updatePassword($_POST['new_password']);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Settings saved.'];
        Flight::redirect('/admin/settings');
    }
}
