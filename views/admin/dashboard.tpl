{% extends 'layout' %}

{% block title %}Dashboard{% endblock %}

{% block content %}
<div class="page-header">
    <h1>Dashboard</h1>
    <a href="/admin/pages/create" class="btn btn-primary">New Page</a>
</div>

<div class="stats">
    <div class="card stat-card">
        <div class="number">{{ total_pages }}</div>
        <div class="label">Total Pages</div>
    </div>
    <div class="card stat-card">
        <div class="number">{{ published_count }}</div>
        <div class="label">Published</div>
    </div>
    <div class="card stat-card">
        <div class="number">{{ draft_count }}</div>
        <div class="label">Drafts</div>
    </div>
</div>
{% endblock %}
