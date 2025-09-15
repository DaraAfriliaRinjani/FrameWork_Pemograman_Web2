<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name') }} - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="height:100vh; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);" class="d-flex justify-content-center align-items-center">

<div class="card shadow-lg p-4" style="width: 350px; border-radius: 15px;">
    <h3 class="text-center mb-2">Login</h3>
    <p class="text-center text-muted">Masuk ke <b>{{ config('app.name') }}</b></p>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
