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

use Enlivenapp\Vision\Engine;

class PluginLoader
{
    public static function loadAll(string $pluginPath, Engine $vision): void
    {
        if (!is_dir($pluginPath)) {
            return;
        }

        $manifests = glob($pluginPath . '/*/plugin.json');
        if ($manifests === false) {
            return;
        }

        foreach ($manifests as $manifest) {
            $config = json_decode(file_get_contents($manifest), true);
            if (!$config || empty($config['class'])) {
                continue;
            }

            $dir = dirname($manifest);
            $file = $config['file'] ?? $config['class'] . '.php';
            $classFile = $dir . '/' . $file;

            if (!file_exists($classFile)) {
                continue;
            }

            require_once $classFile;

            $dirName = basename($dir);
            $fqcn = 'Fizl\\Plugins\\' . $dirName . '\\' . $config['class'];

            if (!class_exists($fqcn)) {
                continue;
            }

            $plugin = new $fqcn();
            if ($plugin instanceof PluginInterface) {
                $plugin->register($vision);
            }
        }
    }
}
