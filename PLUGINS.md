# Fizl3 Plugins

Plugins add custom tags to the [Vision](https://github.com/enlivenapp/Vision) template engine. Once a plugin is loaded, its tags are available in any `.tpl` file - theme layouts, partials, even the 404 page.

Vision tags use the `{% tag_name %}` syntax. Some tags accept arguments, which are space-separated values inside the tag:

```html
{% tag_name %}
{% tag_name 'first_argument' %}
{% tag_name 'first_argument' 'second_argument' %}
```

Arguments are positional. What each argument does depends on the specific tag.

---

## Bundled Plugins

Fizl3 ships with three plugins in the `plugins/` directory.

### Nav

Renders navigation menus from PHP config files. Each config file creates its own tag - you can have as many menus as you need.

#### Configuration

**1.** Create a config file in `plugins/nav/`. The filename determines the tag name: `nav_config.php` creates `{% nav %}`, `sidebar_config.php` creates `{% sidebar %}`, etc.

Each config file returns a PHP array of menu items:

```php
<?php

// plugins/nav/nav_config.php

return [
    ['label' => 'Home', 'path' => '/'],
    ['label' => 'About', 'path' => '/about', 'children' => [
        ['label' => 'Our Team', 'path' => '/about/team'],
        ['label' => 'History', 'path' => '/about/history'],
    ]],
    ['label' => 'Contact', 'path' => '/contact'],
];
```

Each item has:
- `label` - the text displayed in the link
- `path` - the URL the link points to (must start with `/`)
- `children` (optional) - an array of sub-items, same format, nested to any depth

**2.** Add the tag to a template (e.g. `theme/partials/header.tpl`). The tag reads its config file and generates the menu HTML at that spot.

```html
<header>
    <div class="container">
        <a href="/" class="site-title">{{ site_title }}</a>
        {% nav %}
    </div>
</header>
```

The optional argument sets the CSS class on the outer `<ul>` (defaults to the tag name):

```html
{% nav %}              generates <ul class="nav">
{% nav 'main-menu' %}  generates <ul class="main-menu">
```

#### Multiple Menus

Drop another config file in the same directory:

```php
<?php

// plugins/nav/sidebar_config.php

return [
    ['label' => 'Dashboard', 'path' => '/dashboard'],
    ['label' => 'Settings', 'path' => '/settings'],
];
```

Now `{% sidebar %}` is available in any template.

#### Output

Using the config above, if the visitor is on `/about`, `{% nav %}` outputs:

```html
<nav>
    <ul class="nav">
        <li><a href="/">Home</a></li>
        <li class="active">
            <a href="/about">About</a>
            <ul>
                <li class="level-1"><a href="/about/team">Our Team</a></li>
                <li class="level-1"><a href="/about/history">History</a></li>
            </ul>
        </li>
        <li><a href="/contact">Contact</a></li>
    </ul>
</nav>
```

#### Active Page Detection

An item gets `class="active"` when:
- The URL matches the path exactly, OR
- The URL starts with the path (so `/about` is active when viewing `/about/team`)

The home page (`/`) only matches exactly - it won't be active on every page.

---

### NavAuto

Renders a navigation menu automatically from all published pages in the database. No config file - it pulls directly from the pages you've created in the admin panel.

#### Configuration

**1. Create your pages** in the admin panel (`/admin/pages`). Set them to "published" and use the sort order field to control the menu order.

**2. Add the tag to your theme.** Open a template file (for example `theme/partials/header.tpl`) and place the `{% nav_auto %}` tag where you want the menu:

```html
<header>
    <div class="container">
        <a href="/" class="site-title">{{ site_title }}</a>
        {% nav_auto %}
    </div>
</header>
```

The `{% nav_auto %}` tag queries all published pages and generates the menu at that spot. The optional argument sets the CSS class on the outer `<ul>` (defaults to `nav`):

```html
{% nav_auto %}              generates <ul class="nav">
{% nav_auto 'sidebar' %}    generates <ul class="sidebar">
```

#### Output

If you have three published pages (Home, About, Contact), `{% nav_auto %}` outputs:

```html
<nav>
    <ul class="nav">
        <li class="active"><a href="/">Home</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/contact">Contact</a></li>
    </ul>
</nav>
```

Pages with the slug `home` are linked to `/` instead of `/home`. The current page gets `class="active"`.

#### Nav vs NavAuto

- Use **NavAuto** when your navigation should mirror your pages exactly - every published page appears automatically.
- Use **Nav** when you want manual control over which pages appear, in what order, and with what labels.

---

## Creating Your Own Plugin

A plugin is a folder inside `plugins/` containing two files:

```
plugins/greeting/
    plugin.json
    Greeting.php
```

### Step 1: Create plugin.json

This tells Fizl3 about your plugin:

```json
{
    "name": "Greeting",
    "description": "Displays a greeting based on time of day",
    "class": "Greeting"
}
```

- `name` - display name
- `description` - what it does
- `class` - the PHP class name (must match the filename without `.php`)

### Step 2: Create the PHP class

The class must implement `Fizl\Core\PluginInterface`, which has one method: `register()`. Inside `register()`, you add your custom tags to the Vision template engine. Each tag has a name and a callback function that returns HTML.

```php
<?php

declare(strict_types=1);

namespace Fizl\Plugins\greeting;

use Enlivenapp\Vision\Engine;
use Fizl\Core\PluginInterface;

class Greeting implements PluginInterface
{
    public function register(Engine $vision): void
    {
        // Register a tag called "greeting"
        // When {% greeting %} appears in a template, this function runs
        // and the returned HTML replaces the tag
        $vision->tags()->register('greeting', function (string $name = 'visitor') {
            $hour = (int) date('G');

            if ($hour < 12) {
                $time = 'morning';
            } elseif ($hour < 17) {
                $time = 'afternoon';
            } else {
                $time = 'evening';
            }

            return '<p>Good ' . $time . ', '
                . htmlspecialchars($name) . '!</p>';
        });
    }
}
```

### Step 3: Use it in a template

Place the tag in any `.tpl` file. Arguments in the template map to the function parameters in order:

```html
{% greeting %}            outputs: <p>Good afternoon, visitor!</p>
{% greeting 'Alex' %}     outputs: <p>Good afternoon, Alex!</p>
```

### Accessing App Data

Inside a tag callback, you can access Fizl3's models and state through Flight:

```php
// Get all published pages
$pages = \Flight::get('pageModel')->all('published');

// Get a single page by slug
$page = \Flight::get('pageModel')->findBySlug('about');

// Get a setting
$title = \Flight::get('settingModel')->get('site_title');

// Get all settings as an array
$settings = \Flight::get('settingModel')->all();

// Get the current request URL
$url = \Flight::request()->url;
```

### Notes

- Plugins are loaded automatically on every request. No cache clearing needed.
- Tag names must be unique across all plugins. If two plugins register the same tag name, the last one loaded wins.
- Tag callbacks return a string of HTML. That string is inserted into the template where the tag appears.
- Always escape user-facing output with `htmlspecialchars()` to prevent XSS.
- The namespace should match the folder name: `Fizl\Plugins\{folder_name}`.
