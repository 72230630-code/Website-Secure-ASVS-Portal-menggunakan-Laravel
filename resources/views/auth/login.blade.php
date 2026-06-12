<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure ASVS Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="min-height:100vh;background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);display:flex;justify-content:center;align-items:center;font-family:Arial,sans-serif;">

<div class="card" style="width:450px;border:none;border-radius:25px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.35);">

    <div style="background:linear-gradient(135deg,#2563eb,#38bdf8);color:white;text-align:center;padding:35px;">
        <div style="width:90px;height:90px;border-radius:50%;background:white;display:flex;justify-content:center;align-items:center;margin:auto;font-size:40px;">
            🔐
        </div>

        <h2 class="fw-bold mt-3">Secure ASVS Portal</h2>
        <p>OWASP ASVS Level 1 Security</p>
    </div>

    <div style="background:white;padding:35px;">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@gmail.com" value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 12 karakter" minlength="12" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold" style="height:55px;border-radius:12px;">
                Login
            </button>
        </form>

        <div class="text-center mt-4">
            Belum punya akun?
            <a href="{{ route('register') }}">Register</a>
        </div>

    </div>

</div>

</body>
</html>