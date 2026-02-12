@extends('layouts.app')

@section('title', 'Buat Tiket Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3 fw-bold">Tambah Tiket Baru</h5>
            <hr>
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Subjek Masalah</label>
                    <input type="text" name="title" class="form-control" placeholder="Input judul..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan detail kendala..." required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Prioritas</label>
                    <select name="priority" class="form-select">
                        <option value="low">Low (Biasa)</option>
                        <option value="medium" selected>Medium (Penting)</option>
                        <option value="high">High (Mendesak)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('tickets.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-dark">Simpan Tiket</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection