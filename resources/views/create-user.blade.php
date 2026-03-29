@extends('layouts.app')
@section('title', 'Tambah User')
@section('content')

<div class="mb-4">
    <a href="{{ route('user-management.index') }}" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h2 class="fw-bold mt-2 mb-1">Tambah User</h2>
    <p class="text-muted">Isi form berikut untuk menambahkan data pengguna baru.</p>
</div>

<div class="card border-0 shadow-sm" style="max-width:520px;">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-x-circle-fill me-2"></i>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user-management.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">NPM</label>
                <input type="text" class="form-control" name="npm" value="{{ old('npm') }}" placeholder="Masukkan NPM" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Kelas</label>
                <select class="form-select" name="kelas_id" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('user-management.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tambah User
                </button>
            </div>
        </form>
    </div>
</div>

@endsection