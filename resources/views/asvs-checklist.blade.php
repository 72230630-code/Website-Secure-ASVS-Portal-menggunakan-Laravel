<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OWASP ASVS Checklist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:linear-gradient(135deg,#0f172a,#1e3a8a); color:white; min-height:100vh;">

<div class="container py-5">

    <div class="p-4 mb-4 rounded-4" style="background:linear-gradient(135deg,#2563eb,#38bdf8);">
        <h2 class="fw-bold">OWASP ASVS Level 1 Checklist</h2>
        <p class="mb-0">Bukti penerapan Secure Coding Practice pada Secure ASVS Portal.</p>
    </div>

    <a href="/dashboard" class="btn btn-light mb-4">Kembali ke Dashboard</a>

    <div class="card p-4 border-0 rounded-4" style="background:#1e293b;">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ASVS Level 1</th>
                    <th>Implementasi</th>
                    <th>Pengujian</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Authentication Security</td>
                    <td>Login dan register menggunakan validasi Laravel.</td>
                    <td>Login dengan akun valid dan invalid.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Password Security</td>
                    <td>Password minimal 12 karakter dan di-hash.</td>
                    <td>Register password pendek ditolak.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Session Management</td>
                    <td>Session regenerate setelah login.</td>
                    <td>Cek login dan logout.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Access Control</td>
                    <td>Dashboard dan dokumen wajib login.</td>
                    <td>Akses /dashboard tanpa login.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Input Validation</td>
                    <td>Input nama, email, password, dan judul divalidasi.</td>
                    <td>Input kosong atau tidak sesuai ditolak.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>6</td>
                    <td>CSRF Protection</td>
                    <td>Semua form memakai @csrf.</td>
                    <td>Request tanpa token CSRF ditolak.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>7</td>
                    <td>File Upload Security</td>
                    <td>Upload hanya pdf, doc, docx, jpg, png maksimal 2MB.</td>
                    <td>Upload .php/.exe ditolak.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>8</td>
                    <td>Error Handling & Logging</td>
                    <td>Login, register, logout, dan upload dicatat di log.</td>
                    <td>Cek file storage/logs/laravel.log.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>9</td>
                    <td>Security Headers</td>
                    <td>Memakai X-Frame-Options, nosniff, Referrer-Policy, CSP.</td>
                    <td>Cek response header di Burp Suite.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>

                <tr>
                    <td>10</td>
                    <td>Rate Limiting</td>
                    <td>Login dan register dibatasi 5 percobaan per menit.</td>
                    <td>Login salah lebih dari 5 kali.</td>
                    <td><span class="badge bg-success">Sesuai</span></td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>