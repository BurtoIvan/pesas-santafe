<!DOCTYPE html>
<html>
<head><title>Login Pesas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-primary">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center bg-primary text-white">
                    <h3>🏋️ Pesas Santa Fe</h3>
                </div>
                <div class="card-body">
                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                    <form method="POST" action="/login">
                        @csrf
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="admin@pesas.ar" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Clave" required>
                        <button class="btn btn-primary w-100">ENTRAR</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>