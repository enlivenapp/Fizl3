{% extends 'layout' %}

{% block title %}Settings{% endblock %}

{% block content %}
<div class="page-header">
    <h1>Settings</h1>
</div>

<div class="card">
    <form method="post" action="/admin/settings">
        {% csrf %}

        <h3>Site</h3>
        <div class="form-group">
            <label for="site_title">Site Title</label>
            <input type="text" id="site_title" name="site_title" value="{{ site_title }}">
        </div>
        <div class="form-group">
            <label for="site_description">Site Description</label>
            <textarea id="site_description" name="site_description" rows="3">{{ site_description }}</textarea>
        </div>

        <h3 style="margin-top:1.5rem">Change Password</h3>
        <div class="form-group">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" minlength="8" placeholder="At least 8 characters">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" placeholder="Re-enter new password">
        </div>

        <div style="margin-top:1rem">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>
{% endblock %}
