<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 480px;">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white">Data dari Session</div>
        <div class="card-body">
            <table class="table table-borderless mb-3">
                <tr><th style="width: 90px;">Nama</th><td>: {{ $mahasiswa['nama'] }}</td></tr>
                <tr><th>NIM</th><td>: {{ $mahasiswa['nim'] }}</td></tr>
            </table>
            <div class="d-flex gap-2">
                <a href="{{ route('form') }}" class="btn btn-secondary btn-sm">Ubah Data</a>
                <form action="{{ route('hapus') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Hapus Session</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>