<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ page_title }} - {{ site_title }}</title>
    {% if page_description %}
    <meta name="description" content="{{ page_description }}">
    {% endif %}
    <link rel="icon" href="/favicon.ico">
    <link href="/assets/css/bootstrap-lux.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    {% css 'style.css' %}
</head>
<body class="d-flex flex-column min-vh-100">

{% include 'partials/header' %}

<main class="py-5">
    <div class="container">
        {% block content %}
            <div class="page-content">
                {! content !}
            </div>
        {% endblock %}
    </div>
</main>

{% include 'partials/footer' %}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
