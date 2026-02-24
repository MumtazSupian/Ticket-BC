<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Lab: Vulnerable Search</title>
    <!-- Lokasi File: resources/views/security-lab/vulnerable-search.blade.php -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white text-center">
                        <h4 class="mb-0">Modul Security Lab: Simulasi XSS</h4>
                    </div>
                    <div class="card-body">
                        <!-- Form Pencarian (GET) sesuai instruksi -->
                        <form action="{{ url('/security-testing/vulnerable/search') }}" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control" placeholder="Masukkan kata kunci pencarian..." value="{{ request('q') }}">
                                <button class="btn btn-primary" type="submit">Cari</button>
                            </div>
                        </form>

                        <hr>

                        <!-- Area 1: Hasil Pencarian Raw (Langkah 1) -->
                        <div class="mb-4 p-3 bg-white border border-danger rounded">
                            <h6 class="text-danger fw-bold">Area 1: Raw Output (Tanpa Sanitasi - Rentan XSS)</h6>
                            <p class="small text-muted">Menggunakan sintaks <code>{!! '$query' !!}</code></p>
                            <div class="p-2 bg-light rounded">
                                Hasil Pencarian: {!! $query !!}
                            </div>
                        </div>

                        <!-- Area 2: Hasil Pencarian Aman (Langkah 2) -->
                        <div class="p-3 bg-white border border-success rounded">
                            <h6 class="text-success fw-bold">Area 2: Secure Output (Dengan HTML Escaping - Aman)</h6>
                            <p class="small text-muted">Menggunakan sintaks <code>@{{ $query }}</code></p>
                            <div class="p-2 bg-light rounded">
                                Hasil Pencarian: {{ $query }}
                            </div>
                        </div>

                        <div class="mt-4 p-3 bg-info bg-opacity-10 rounded border border-info">
                            <h5>Instruksi Pengujian:</h5>
                            <p>Copy dan paste payload XSS berikut ke dalam kotak pencarian:</p>
                            <code class="d-block p-2 bg-dark text-warning rounded">&lt;script&gt;alert('XSS Berhasil!')&lt;/script&gt;</code>
                            <p class="mt-2 small">Perhatikan bahwa Area 1 akan mengeksekusi script (alert muncul), sedangkan Area 2 hanya menampilkan teks script-nya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
