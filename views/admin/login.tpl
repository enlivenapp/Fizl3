<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login -Fizl3</title>
    <link rel="icon" href="/favicon.ico">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#f5f5f5;display:flex;align-items:center;justify-content:center;min-height:100vh}
        .login-card{background:#fff;padding:2rem;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.1);width:100%;max-width:360px}
        .login-card h1{text-align:center;margin-bottom:1.5rem;font-size:1.5rem}
        .form-group{margin-bottom:1rem}
        .form-group label{display:block;margin-bottom:.25rem;font-weight:600;font-size:.9rem}
        .form-group input{width:100%;padding:.6rem;border:1px solid #ddd;border-radius:4px;font-size:1rem}
        .form-group input:focus{border-color:#0984e3;outline:none}
        .btn{width:100%;padding:.6rem;background:#0984e3;color:#fff;border:none;border-radius:4px;font-size:1rem;cursor:pointer}
        .btn:hover{background:#0773c5}
        .error{color:#d63031;font-size:.85rem;margin-bottom:1rem;text-align:center}
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Fizl3</h1>
        {% if error %}
            <div class="error">{{ error }}</div>
        {% endif %}
        <form method="post" action="/admin/login">
            {% csrf %}
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>
</html>
