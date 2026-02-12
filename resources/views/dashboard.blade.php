<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPort Suite | Dashboard MVP</title>
    <style>
        body { font-family: Inter, Arial, sans-serif; background:#0b1220; color:#e5e7eb; margin:0; }
        .container { max-width:960px; margin:40px auto; padding:24px; }
        .card { background:#111827; border:1px solid #1f2937; border-radius:12px; padding:16px; margin-bottom:16px; }
        input, button { padding:10px; border-radius:8px; border:1px solid #374151; background:#1f2937; color:#fff; }
        button { cursor:pointer; background:#2563eb; border:none; }
        pre { background:#030712; padding:12px; border-radius:10px; overflow:auto; }
    </style>
</head>
<body>
<div class="container">
    <h1>SmartPort Suite · Dashboard en tiempo real (MVP)</h1>
    <div class="card">
        <p>1) Login con usuario demo para generar token:</p>
        <input id="email" value="admin@smartport.local">
        <input id="password" type="password" value="SmartPort123!">
        <button onclick="login()">Login</button>
    </div>
    <div class="card">
        <p>2) Consultar KPIs:</p>
        <button onclick="loadDashboard()">Actualizar Dashboard</button>
        <pre id="output">Sin datos...</pre>
    </div>
</div>
<script>
let token = '';
async function login() {
    const response = await fetch('/api/v1/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        })
    });
    const data = await response.json();
    token = data.token || '';
    document.getElementById('output').textContent = JSON.stringify(data, null, 2);
}
async function loadDashboard() {
    const response = await fetch('/api/v1/dashboard/realtime', {
        headers: { 'Authorization': `Bearer ${token}` }
    });
    const data = await response.json();
    document.getElementById('output').textContent = JSON.stringify(data, null, 2);
}
</script>
</body>
</html>
