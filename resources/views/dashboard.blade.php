<!DOCTYPE html>
<html>
<head><title>DASHBOARD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 text-center">
    <h1 class="display-1 text-success">🏆 ENTROOOOOOOOO AL FIN 🏆</h1>
    <h2>Bienvenido {{ session('user_name') }} ({{ session('user_role') }})</h2>
    <hr>
    <p class="lead">Ya estamos adentro, Burto. Ahora sí arrancamos de verdad.</p>
    <a href="/login" class="btn btn-danger">Salir</a>
</div>
</body>
</html>