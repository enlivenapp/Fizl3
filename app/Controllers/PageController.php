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

class PageController
{
    public function show(string $slug): void
    {
        $page = Flight::get('pageModel')->findBySlug($slug);
        $settings = Flight::get('settingModel')->all();
        $themePath = Flight::get('config')['theme']['path'];

        if (!$page) {
            Flight::response()->status(404);

            $notFoundTpl = $themePath . '/404.tpl';
            if (file_exists($notFoundTpl)) {
                Flight::vision($notFoundTpl, array_merge($settings, [
                    'page_title' => 'Page Not Found',
                    'page_description' => '',
                    'content' => '<h1>Page Not Found</h1><p>The page you are looking for does not exist.</p>',
                ]), $themePath . '/');
            } else {
                echo '<h1>404 - Page Not Found</h1>';
            }
            return;
        }

        Flight::vision($themePath . '/layouts/default.tpl', array_merge($settings, [
            'page' => $page,
            'content' => $page['body'],
            'page_title' => $page['meta_title'] ?: $page['title'],
            'page_description' => $page['meta_description'] ?: ($settings['site_description'] ?? ''),
        ]), $themePath . '/');
    }
}
