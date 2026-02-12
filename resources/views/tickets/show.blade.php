@extends('layouts.app')

@section('title', 'Detail Tiket #' . $ticket->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="{{ route('tickets.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Detail Tiket #{{ $ticket->id }}</h5>
                <span class="badge bg-dark">{{ strtoupper($ticket->status) }}</span>
            </div>
            <div class="card-body">
                <h3 class="fw-bold text-dark">{{ $ticket->title }}</h3>
                <div class="d-flex gap-3 mb-4 text-muted small">
                    <span><i class="bi bi-person"></i> {{ $ticket->user->name ?? 'User' }}</span>
                    <span><i class="bi bi-calendar"></i> {{ $ticket->created_at->format('d M Y, H:i') }}</span>
                    <span><i class="bi bi-flag"></i> Prioritas: {{ ucfirst($ticket->priority) }}</span>
                </div>

                <label class="form-label fw-bold small text-muted text-uppercase">Deskripsi Masalah</label>
                <div class="p-3 bg-light border rounded mb-4" style="white-space: pre-wrap;">{{ $ticket->description }}</div>

                <div class="d-flex justify-content-between border-top pt-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit Tiket
                        </a>
                        @if($ticket->status !== 'closed')
                        <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="d-inline">
                            @csrf @method('PUT')
                            <input type="hidden" name="title" value="{{ $ticket->title }}">
                            <input type="hidden" name="description" value="{{ $ticket->description }}">
                            <input type="hidden" name="status" value="closed">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-check-lg"></i> Selesaikan
                            </button>
                        </form>
                        @endif
                    </div>

                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Hapus tiket ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection