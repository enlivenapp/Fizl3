<p align="center">
  <img src="public/assets/img/fizl3-logo.png" alt="Fizl3" width="200">
</p>

# Fizl3

A simple, lightweight CMS built on [FlightPHP](https://flightphp.com/), [Vision](https://github.com/enlivenapp/Vision) template engine and SQLite. No complex setup, no heavy frameworks, just a simple, fast website.

I chose this to tinker with and learn writing code with AI Agents. 'Fizl' has some potential issues with copyright as other companies have products named 'fizl', It appears Adam's(see credits below) was the first 'fizl' though way back in the day.  I don't expect anything to come of this project as my sites are set on keeping [Pubvana CMS](https://github.com/Pubvana-CMS/pubvana) up to date.

## Requirements

- PHP 8.2+
- PDO SQLite extension
- Apache or Nginx
- FlightPHP v3^

## Installation

### Composer

```bash
composer create-project fizl3/fizl3 your-site
```

### Zip

Download the latest release, extract it to your web root, and run:

```bash
composer install
```

### First Run

On first run, Fizl3 automatically:

- Creates a SQLite database (zero configuration)
- Seeds a default admin user (`admin` / `admin`)
- Creates a published home page

**Change the default password immediately** via Settings in the admin panel.

## Support & Updates

There won't be much, if any, coding work done on this project.  It's possible if you find a bug that I may have time to fix it, [Get in touch](https://github.com/enlivenapp) and I'll do what I can. 

Devs, PRs are welcome.

## Directory Structure

```
fizl/
├── app/                    # Application code
│   ├── bootstrap.php       # Routes, services, Vision tags
│   ├── Core/               # Database, Auth
│   ├── Controllers/        # Auth, Admin, Page controllers
│   ├── Models/             # Page, Setting models
│   └── Middleware/          # Auth middleware
├── config/
│   └── config.php          # Database path, theme path, etc.
├── database/               # SQLite database (auto-created)
├── plugins/                # Drop-in plugins
├── public/                 # Web root
│   ├── index.php           # Entry point
│   ├── .htaccess           # Apache rewrite rules
│   └── assets/             # Public CSS, JS, images
├── theme/                  # Theme templates
│   ├── layouts/            # Layout templates (.tpl)
│   ├── partials/           # Reusable partials (.tpl)
│   └── 404.tpl             # Custom 404 page
├── views/
│   └── admin/              # Admin panel templates
├── composer.json
├── nginx.conf.example      # Nginx configuration example
└── LICENSE
```

## Admin Panel

Access the admin panel at `/admin`. Default credentials:

- **Username:** admin
- **Password:** admin

### Features

- **Pages** - Create, edit, and delete pages with a WYSIWYG editor (Jodit)
- **SEO** - Meta title and description per page
- **Settings** - Site title, description, password management
- **Draft/Published** - Control page visibility

### Page Slugs

Each page has a unique slug that becomes its URL. Slugs support nested paths:

- `about` serves at `/about`
- `about/team` serves at `/about/team`
- `home` is the default home page (serves at `/`)

Slug uniqueness is enforced on save.

## Theming

Themes use [Vision](https://github.com/enlivenapp/Vision) templates (`.tpl` files). The theme directory contains layouts, partials, and a 404 template. Public assets (CSS, JS, images) live in `public/assets/`.

### Vision Tags

Fizl3 registers these custom Vision tags for use in templates:

| Tag | Example | Output |
|-----|---------|--------|
| `css` | `{% css 'style.css' %}` | `<link>` tag |
| `js` | `{% js 'app.js' %}` | `<script>` tag |
| `img` | `{% img 'logo.png' 'Alt text' %}` | `<img>` tag |
| `site_url` | `{% site_url 'about' %}` | `/about` |
| `current_year` | `{% current_year %}` | `2026` |
| `csrf` | `{% csrf %}` | Hidden CSRF input field |

### Template Inheritance

Layouts define blocks that page content fills:

```html
{# layouts/default.tpl #}
<!DOCTYPE html>
<html>
<head><title>{{ page_title }} - {{ site_title }}</title></head>
<body>
    {% include 'partials/header' %}
    <main>
        {% block content %}
            {! content !}
        {% endblock %}
    </main>
    {% include 'partials/footer' %}
</body>
</html>
```

## Plugins

Fizl3 ships with two bundled plugins: **Nav** (manual navigation from a config file) and **NavAuto** (auto-generated navigation from published pages). You can also create your own.

See [PLUGINS.md](PLUGINS.md) for full documentation, usage examples, and a guide to creating custom plugins.

## Web Server Configuration

### Apache

The included `public/.htaccess` handles URL rewriting. Ensure `mod_rewrite` is enabled and `AllowOverride All` is set for the public directory.

### Nginx

See `nginx.conf.example` for a ready-to-use configuration.

### HTTPS

HTTPS redirect rules are included (commented out) in `public/.htaccess`. For Nginx, the example config includes an HTTP-to-HTTPS redirect block. Uncomment or enable as needed for production.

## Security

- Passwords hashed with bcrypt
- CSRF protection on all forms
- Rate limiting on login (10 attempts, 30-minute lockout)
- Session regeneration every 25 minutes
- 12-hour session timeout from last activity
- Secure, httponly, SameSite=Lax session cookies
- Auto-escaped template output (Vision)
- No arbitrary PHP execution in templates

## Credits

Based on the original [Fizl](https://github.com/sophistry/Fizl) by [Adam Fairholm](https://github.com/adamfairholm).

## License

MIT - see [LICENSE](LICENSE) for details.
