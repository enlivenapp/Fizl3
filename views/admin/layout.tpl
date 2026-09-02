<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{% block title %}Admin{% endblock %} -Fizl3</title>
    <link rel="icon" href="/favicon.ico">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#f5f5f5;color:#333}

        .admin-nav{background:#2d3436;padding:0 1.5rem;display:flex;align-items:center;height:56px}
        .admin-nav .brand{color:#fff;font-size:1.25rem;font-weight:700;text-decoration:none;margin-right:2rem}
        .admin-nav a{color:#b2bec3;text-decoration:none;padding:0 .75rem;font-size:.9rem}
        .admin-nav a:hover,.admin-nav a.active{color:#fff}
        .admin-nav .spacer{flex:1}

        .container{max-width:1200px;margin:0 auto;padding:1.5rem}

        .alert{padding:.75rem 1rem;margin-bottom:1rem;border-radius:4px}
        .alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
        .alert-error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}

        .card{background:#fff;border-radius:6px;padding:1.5rem;margin-bottom:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08)}

        .btn{display:inline-block;padding:.5rem 1rem;border:none;border-radius:4px;cursor:pointer;font-size:.9rem;text-decoration:none;line-height:1.4}
        .btn-primary{background:#0984e3;color:#fff}
        .btn-primary:hover{background:#0773c5}
        .btn-danger{background:#d63031;color:#fff}
        .btn-danger:hover{background:#b71c1c}
        .btn-sm{padding:.25rem .5rem;font-size:.8rem}

        table{width:100%;border-collapse:collapse}
        th,td{padding:.75rem;text-align:left;border-bottom:1px solid #eee}
        th{font-weight:600;color:#666;font-size:.85rem;text-transform:uppercase}

        .form-group{margin-bottom:1rem}
        .form-group label{display:block;margin-bottom:.25rem;font-weight:600;font-size:.9rem}
        .form-group input,.form-group select,.form-group textarea{width:100%;padding:.5rem;border:1px solid #ddd;border-radius:4px;font-size:.9rem;font-family:inherit}
        .form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#0984e3;outline:none}

        .form-row{display:flex;gap:1rem}
        .form-row .form-group{flex:1}

        .page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem}
        .page-header h1{font-size:1.5rem}

        .stats{display:flex;gap:1rem}
        .stat-card{flex:1;text-align:center}
        .stat-card .number{font-size:2rem;font-weight:700;color:#0984e3}
        .stat-card .label{font-size:.85rem;color:#666}

        .status-badge{display:inline-block;padding:.15rem .5rem;border-radius:3px;font-size:.75rem;font-weight:600}
        .status-published{background:#d4edda;color:#155724}
        .status-draft{background:#fff3cd;color:#856404}

        .seo-section{margin-top:1rem;padding-top:1rem;border-top:1px solid #eee}
        .seo-toggle{cursor:pointer;color:#0984e3;font-size:.9rem}
    </style>
    {% block head %}{% endblock %}
</head>
<body>
    <nav class="admin-nav">
        <a href="/admin" class="brand"><img src="/assets/img/fizl3-trans-back-white-text.png" alt="Fizl3" height="48"></a>
        <a href="/admin/pages" {% if active_nav == 'pages' %}class="active"{% endif %}>Pages</a>
        <a href="/admin/settings" {% if active_nav == 'settings' %}class="active"{% endif %}>Settings</a>
        <span class="spacer"></span>
        <a href="/" target="_blank">View Site</a>
        <form method="post" action="/admin/logout" style="display:inline;margin:0">
            {% csrf %}
            <button type="submit" style="background:none;border:none;color:#b2bec3;padding:0 .75rem;font-size:.9rem;cursor:pointer">Logout</button>
        </form>
    </nav>

    <div class="container">
        {% if flash %}
            <div class="alert alert-{{ flash.type }}">{! flash.message !}</div>
        {% endif %}

        {% block content %}{% endblock %}
    </div>

    {% block scripts %}{% endblock %}
</body>
</html>
