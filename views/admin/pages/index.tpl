{% extends 'layout' %}

{% block title %}Pages{% endblock %}

{% block content %}
<div class="page-header">
    <h1>Pages</h1>
    <a href="/admin/pages/create" class="btn btn-primary">New Page</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Updated</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {% for page in pages %}
            <tr>
                <td>{{ page.title }}</td>
                <td>/{{ page.slug }}</td>
                <td><span class="status-badge status-{{ page.status }}">{{ page.status }}</span></td>
                <td>{{ page.updated_at }}</td>
                <td>
                    <a href="/admin/pages/{{ page.id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                    <form method="post" action="/admin/pages/{{ page.id }}/delete" style="display:inline" onsubmit="return confirm('Delete this page?')">
                        {% csrf %}
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
