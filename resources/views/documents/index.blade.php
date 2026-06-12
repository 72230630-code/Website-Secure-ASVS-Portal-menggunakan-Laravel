<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dokumen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:linear-gradient(135deg,#0f172a,#111827,#1e3a8a);min-height:100vh;color:white;font-family:Arial,sans-serif;">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4" style="background:linear-gradient(135deg,#2563eb,#38bdf8);border-radius:24px;padding:30px;">
        <div>
            <h2 class="fw-bold mb-1">Kelola Dokumen</h2>
            <p class="mb-0">Upload dokumen aman sesuai OWASP ASVS Level 1</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-light">
            Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Upload gagal!</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="clientError" class="alert alert-danger d-none">
        <strong>Upload gagal!</strong>
        <ul class="mb-0">
            <li id="clientErrorText"></li>
        </ul>
    </div>

    <div class="p-4 mb-4" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:24px;">
        <h4 class="fw-bold mb-3">Upload Dokumen Aman</h4>

        <form id="uploadForm" method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Dokumen</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Masukkan judul dokumen"
                    value="{{ old('title') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Upload File</label>
                <input
                    type="file"
                    name="file"
                    id="fileInput"
                    class="form-control"
                    required
                >

                <small class="text-light">
                    Format: PDF, DOC, DOCX, JPG, PNG. Maksimal 2MB.
                </small>
            </div>

            <button type="submit" class="btn btn-primary px-4">
                Upload Dokumen
            </button>
        </form>
    </div>

    <div class="p-4" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:24px;">
        <h4 class="fw-bold mb-3">Daftar Dokumen</h4>

        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Nama File</th>
                    <th>Tanggal Upload</th>
                </tr>
            </thead>

            <tbody>
                @forelse($documents as $index => $doc)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $doc->title }}</td>
                        <td>{{ $doc->original_name }}</td>
                        <td>{{ $doc->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada dokumen.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
    const uploadForm = document.getElementById('uploadForm');
    const fileInput = document.getElementById('fileInput');
    const clientError = document.getElementById('clientError');
    const clientErrorText = document.getElementById('clientErrorText');

    const maxSize = 2 * 1024 * 1024;

    const allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'png'];

    uploadForm.addEventListener('submit', function(event) {
        clientError.classList.add('d-none');
        clientErrorText.innerText = '';

        const file = fileInput.files[0];

        if (!file) {
            event.preventDefault();
            clientError.classList.remove('d-none');
            clientErrorText.innerText = 'File wajib diupload.';
            return;
        }

        const fileName = file.name;
        const fileSize = file.size;
        const fileExtension = fileName.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
            event.preventDefault();
            clientError.classList.remove('d-none');
            clientErrorText.innerText = 'Format file tidak diizinkan. Hanya PDF, DOC, DOCX, JPG, dan PNG.';
            return;
        }

        if (fileSize > maxSize) {
            event.preventDefault();
            clientError.classList.remove('d-none');
            clientErrorText.innerText = 'Ukuran file terlalu besar. Maksimal file yang diizinkan adalah 2MB.';
            return;
        }
    });
</script>

</body>
</html>