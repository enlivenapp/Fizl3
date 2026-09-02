{% extends 'layout' %}

{% block title %}{% if editing %}Edit Page{% else %}New Page{% endif %}{% endblock %}

{% block head %}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.css">
{% endblock %}

{% block content %}
<div class="page-header">
    <h1>{% if editing %}Edit Page{% else %}New Page{% endif %}</h1>
</div>

<div class="card">
    <form method="post" action="{% if editing %}/admin/pages/{{ page.id }}/update{% else %}/admin/pages/store{% endif %}">
        {% csrf %}

        <div class="form-row">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ page.title | default('') }}" required>
            </div>
            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ page.slug | default('') }}" required pattern="[a-z0-9]+([/-][a-z0-9]+)*" placeholder="e.g. about/team">
            </div>
        </div>

        <div class="form-group">
            <label for="body">Content</label>
            <textarea id="body" name="body" rows="20">{{ page.body | default('') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft" {% if page.status == 'draft' %}selected{% endif %}>Draft</option>
                    <option value="published" {% if page.status == 'published' %}selected{% endif %}>Published</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ page.sort_order | default(0) }}">
            </div>
        </div>

        <div class="seo-section">
            <details>
                <summary class="seo-toggle">SEO Settings</summary>
                <div style="margin-top:1rem">
                    <div class="form-group">
                        <label for="meta_title">Meta Title</label>
                        <input type="text" id="meta_title" name="meta_title" value="{{ page.meta_title | default('') }}">
                    </div>
                    <div class="form-group">
                        <label for="meta_description">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="3">{{ page.meta_description | default('') }}</textarea>
                    </div>
                </div>
            </details>
        </div>

        <div style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">{% if editing %}Update Page{% else %}Create Page{% endif %}</button>
            <a href="/admin/pages" style="margin-left:.5rem">Cancel</a>
        </div>
    </form>
</div>
{% endblock %}

{% block scripts %}
<script src="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.js"></script>
<script>
    const editor = Jodit.make('#body', {
        height: 500,
        toolbarAdaptive: false,
    });

    {% if not editing %}
    document.getElementById('title').addEventListener('input', function () {
        const slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9\s\-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
        document.getElementById('slug').value = slug;
    });
    {% endif %}
</script>
{% endblock %}
