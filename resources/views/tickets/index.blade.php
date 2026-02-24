@extends('layouts.app')

@section('title', 'Daftar Tiket')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Tiket Konser</h4>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tiket Baru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Judul Tiket</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Pelapor</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $ticket->title }}</span><br>
                                <small class="text-muted">{{ $ticket->created_at->format('d M Y') }}</small>
                            </td>
                            <td>
                                @if ($ticket->status == 'open')
                                    <span class="badge bg-warning text-dark px-3">Open</span>
                                @elseif($ticket->status == 'in_progress')
                                    <span class="badge bg-primary px-3">In Progress</span>
                                @elseif($ticket->status == 'closed')
                                    <span class="badge bg-success px-3">Closed</span>
                                @else
                                    <span class="badge bg-secondary px-3">{{ $ticket->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($ticket->priority == 'high')
                                    <span class="text-danger small fw-bold"><i></i> High</span>
                                @elseif($ticket->priority == 'medium')
                                    <span class="text-warning small fw-bold"><i></i> Medium</span>
                                @else
                                    <span class="text-success small fw-bold"><i></i> Low</span>
                                @endif
                            </td>
                            <td>{{ $ticket->user->name ?? 'User' }}</td>
                            <td class="text-end pe-3">
                                <div class="btn-group">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="btn btn-sm btn-outline-dark">Detail</a>
                                    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-dark"><i
                                            class="bi bi-pencil"></i></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada tiket yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tickets->links() }}
    </div>
@endsection
