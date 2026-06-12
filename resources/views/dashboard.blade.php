<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure ASVS Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body style="background:linear-gradient(135deg,#020617,#0f172a,#1e3a8a);color:white;overflow-x:hidden;min-height:100vh;">

<div style="width:270px;height:100vh;position:fixed;background:rgba(15,23,42,.95);border-right:1px solid rgba(255,255,255,.08);padding:30px 20px;">

    <h3 class="fw-bold mb-4">
        <i class="bi bi-shield-lock-fill" style="font-size:32px;color:#38bdf8;"></i>
        Secure ASVS
    </h3>

    <a href="{{ route('dashboard') }}" class="d-block text-decoration-none text-light p-3 rounded mb-2">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('documents.index') }}" class="d-block text-decoration-none text-light p-3 rounded mb-2">
        <i class="bi bi-file-earmark-lock2-fill"></i> Kelola Dokumen
    </a>

    <a href="{{ route('asvs.checklist') }}" class="d-block text-decoration-none text-light p-3 rounded mb-2">
        <i class="bi bi-shield-check"></i> Checklist OWASP
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100 mt-3">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>

</div>

<div style="margin-left:290px;padding:35px;">

    <div class="mb-4" style="background:linear-gradient(135deg,#2563eb,#38bdf8);border-radius:25px;padding:35px;">
        <h1 class="fw-bold">
            Welcome Back, {{ auth()->user()->name }}
        </h1>

        <p class="mb-0">
            Secure Coding Practice Based on OWASP ASVS Level 1
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:25px;">
                <div style="font-size:35px;">👤</div>
                <div class="text-light">User Role</div>
                <div class="fs-2 fw-bold">{{ auth()->user()->role }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:25px;">
                <div style="font-size:35px;">✉️</div>
                <div class="text-light">Email</div>
                <div class="fs-5 fw-bold">{{ auth()->user()->email }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);border-radius:20px;padding:25px;">
                <div style="font-size:35px;">📄</div>
                <div class="text-light">Total Dokumen</div>
                <div class="fs-2 fw-bold">{{ $totalDocuments }}</div>
            </div>
        </div>

    </div>

</div>

</body>
</html>