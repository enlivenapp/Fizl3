<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/enlivenapp/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Plugins\nav;

use Enlivenapp\Vision\Engine;
use Fizl\Core\PluginInterface;
use Flight;

class Nav implements PluginInterface
{
    public function register(Engine $vision): void
    {
        $configs = glob(__DIR__ . '/*_config.php');

        foreach ($configs as $configFile) {
            $tagName = basename($configFile, '_config.php');

            $vision->tags()->register($tagName, function (string $class = '') use ($configFile, $tagName) {
                if ($class === '') {
                    $class = $tagName;
                }
                $items = require $configFile;
                if (!is_array($items) || empty($items)) {
                    return '';
                }

                $currentUrl = '/' . trim(Flight::request()->url, '/');

                return '<ul class="' . htmlspecialchars($class, ENT_QUOTES) . '">'
                    . $this->renderItems($items, $currentUrl)
                    . '</ul>';
            });
        }
    }

    private function renderItems(array $items, string $currentUrl, int $depth = 0): string
    {
        $html = '';

        foreach ($items as $item) {
            $path = $item['path'] ?? '/';
            $label = $item['label'] ?? '';
            $isActive = ($currentUrl === $path)
                || ($path !== '/' && str_starts_with($currentUrl, $path));
            $activeClass = $isActive ? ' active' : '';

            if (!empty($item['children'])) {
                $html .= '<li class="nav-item has-children' . $activeClass . '">';
                $html .= '<a class="nav-link" href="' . htmlspecialchars($path, ENT_QUOTES) . '">'
                    . htmlspecialchars($label) . '</a>';
                $html .= '<ul class="nav-children">'
                    . $this->renderItems($item['children'], $currentUrl, $depth + 1)
                    . '</ul>';
                $html .= '</li>';
            } else {
                $html .= '<li class="nav-item' . $activeClass . '"><a class="nav-link' . $activeClass . '" href="'
                    . htmlspecialchars($path, ENT_QUOTES) . '">'
                    . htmlspecialchars($label) . '</a></li>';
            }
        }

        return $html;
    }
}
