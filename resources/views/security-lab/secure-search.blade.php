<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Keamanan: Secure Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .secure-header { background-color: #d1e7dd; padding: 20px; border-bottom: 5px solid #198754; }
    </style>
</head>
<body>
    <div class="secure-header text-center">
        <h1 class="text-success">✅ HALAMAN INI AMAN (SECURE) ✅</h1>
        <p>Halaman ini menunjukkan perbaikan kerentanan XSS menggunakan fitur standar Laravel.</p>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-success">
                    <div class="card-body">
                        <form action="{{ route('security-lab.secure') }}" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="query" class="form-control" placeholder="Cari sesuatu..." value="{{ request('query') }}">
                                <button class="btn btn-success" type="submit">Cari</button>
                            </div>
                        </form>

                        <hr>

                        <h4>Hasil Pencarian untuk:</h4>
                        <div class="alert alert-info">
                            {{-- 
                                LANGKAH 2: PERBAIKAN KERENTANAN XSS
                                Menggunakan sintaks {{ }} (escaped echo) bawaan Laravel.
                                Laravel secara otomatis menjalankan function htmlspecialchars() 
                                sehingga karakter berbahaya seperti < dan > diubah menjadi entitas HTML.
                            --}}
                            {{ $query }}
                        </div>

                        <div class="mt-4 p-3 bg-light border-start border-4 border-info">
                            <h5>Mengapa ini aman?</h5>
                            <p>Sintaks <code>{{ '{{ $query }}' }}</code> akan mengubah payload XSS menjadi teks murni:</p>
                            <ul>
                                <li><code>&lt;script&gt;</code> menjadi <code>&amp;lt;script&amp;gt;</code></li>
                            </ul>
                            <p>Dengan demikian, browser tidak akan menganggap input tersebut sebagai tag script yang bisa dijalankan, melainkan hanya teks biasa yang ditampilkan di layar.</p>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('security-lab.comments') }}" class="btn btn-primary d-block">Langkah Selanjutnya: Form Komentar Aman</a>
                            <a href="{{ route('security-lab.vulnerable') }}" class="btn btn-link mt-2 text-muted">Kembali ke Halaman Rentan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
