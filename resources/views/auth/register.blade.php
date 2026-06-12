<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Secure ASVS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="min-height:100vh;background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);display:flex;justify-content:center;align-items:center;font-family:Arial,sans-serif;">

<div class="card" style="width:450px;border:none;border-radius:25px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.35);">

    <div style="background:linear-gradient(135deg,#2563eb,#38bdf8);color:white;text-align:center;padding:35px;">
        <h1 class="fw-bold">Buat Akun</h1>
        <p>Pendaftaran Aman</p>
    </div>

    <div style="background:white;padding:35px;">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Register gagal!</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Nama</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">E-mail</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 12 karakter" minlength="12" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" minlength="12" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold" style="height:55px;border-radius:12px;">
                Daftar
            </button>
        </form>

        <div class="text-center mt-4">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk</a>
        </div>

    </div>

</div>

</body>
</html>