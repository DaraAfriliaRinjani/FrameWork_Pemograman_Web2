<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <div class="card shadow p-4">
        <h3 class="mb-3"> Halo, {{ $user->name }}</h3>
        <p class="text-muted">Role Anda: <b>{{ ucfirst($user->role) }}</b></p>

        <div class="mt-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
