<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Lab: Task 3 - Comments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Task 3: Simulasi Form Komentar</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success small">{{ session('success') }}</div>
                        @endif

                        <form action="{{ url('/security-testing/comments') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}">
                                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Komentar</label>
                                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="3">{{ old('content') }}</textarea>
                                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text small">Coba masukkan tag HTML untuk menguji sanitasi <code>strip_tags()</code> di Controller.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="mb-0">Daftar Komentar (Output Aman)</h4>
                    </div>
                    <div class="card-body">
                        @forelse($comments as $comment)
                            <div class="mb-3 p-2 bg-white border rounded">
                                <strong class="text-primary">{{ $comment['username'] }}</strong> 
                                <span class="badge bg-light text-dark float-end">{{ $comment['time'] }}</span>
                                <p class="mb-0 mt-1">
                                    {{-- Render secara aman menggunakan double curly braces --}}
                                    {{ $comment['content'] }}
                                </p>
                            </div>
                        @empty
                            <p class="text-muted text-center">Belum ada komentar.</p>
                        @endforelse
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="{{ url('/security-testing/search') }}" class="btn btn-link">Kembali ke Search Lab</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
