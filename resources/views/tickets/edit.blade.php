@extends('layouts.app')

@section('title', 'Edit Tiket #' . $ticket->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">
            <h5 class="mb-3 fw-bold">Update Tiket</h5>
            <hr>
            <form action="{{ route('tickets.update', $ticket) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Tiket</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $ticket->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $ticket->description) }}</textarea>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Prioritas</label>
                        <select name="priority" class="form-select">
                            <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-dark px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection