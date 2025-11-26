<!DOCTYPE html>
<html>
<head>
    <title>Login - Pesas Santa Fe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#0d6efd}.card{max-width:400px;margin:auto;margin-top:10%}</style>
</head>
<body>
<div class="card">
    <div class="card-body text-center">
        <h2 class="text-primary">Federación Pesas Santa Fe</h2>
        <form method="POST" action="/login">
            @csrf
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="admin@pesas.ar" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" value="12345678" required>
            <button class="btn btn-primary w-100">INGRESAR</button>
        </form>
    </div>
</div>
</body>
</html>