<?php

/**
 * Fizl3 - Simple, lightweight CMS
 *
 * @copyright  Copyright (c) 2026, Enlivenapp
 * @license    MIT License
 * @link       https://github.com/Fizl3/Fizl3
 */

declare(strict_types=1);

namespace Fizl\Core;

use Enlivenapp\Vision\Engine;

interface PluginInterface
{
    public function register(Engine $vision): void;
}
