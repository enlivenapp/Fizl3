<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Plugins\nav_auto;

use Enlivenapp\Vision\Engine;
use Fizl\Core\PluginInterface;
use Flight;

class NavAuto implements PluginInterface
{
    public function register(Engine $vision): void
    {
        $vision->tags()->register('nav_auto', function (string $class = 'nav') {
            $pages = Flight::get('pageModel')->all('published');
            $currentUrl = '/' . trim(Flight::request()->url, '/');

            $html = '<ul class="' . htmlspecialchars($class, ENT_QUOTES) . '">';

            foreach ($pages as $page) {
                $path = '/' . $page['slug'];
                if ($page['slug'] === 'home') {
                    $path = '/';
                }

                $isActive = ($currentUrl === $path);
                $activeClass = $isActive ? ' active' : '';

                $html .= '<li class="nav-item' . $activeClass . '"><a class="nav-link' . $activeClass . '" href="'
                    . htmlspecialchars($path, ENT_QUOTES) . '">'
                    . htmlspecialchars($page['title']) . '</a></li>';
            }

            $html .= '</ul>';

            return $html;
        });
    }
}
