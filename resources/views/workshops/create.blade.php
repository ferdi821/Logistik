@extends('layouts.sbadmin')

@section('title', 'Tambah Mitra Bengkel')

@section('content')
<h1 class="mt-4">Tambah Mitra Bengkel</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('workshops.index') }}">Mitra Bengkel</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Data Bengkel Rekanan</div>
    <div class="card-body">
        <form action="{{ route('workshops.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Bengkel <span class="text-danger">*</span></label>
                    <input type="text" name="nama_bengkel" class="form-control @error('nama_bengkel') is-invalid @enderror" value="{{ old('nama_bengkel') }}" placeholder="Contoh: Bengkel Maju Jaya Diesel" required>
                    @error('nama_bengkel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bidang Spesialis <span class="text-danger">*</span></label>
                    <select name="spesialis" class="form-select @error('spesialis') is-invalid @enderror" required>
                        <option value="Umum & Mesin">Umum & Mesin</option>
                        <option value="Kaki-kaki & Ban">Kaki-kaki & Ban</option>
                        <option value="Kelistrikan & AC">Kelistrikan & AC</option>
                        <option value="Body Repair & Cat">Body Repair & Cat</option>
                        <option value="Dealer Resmi / ATPM">Dealer Resmi / ATPM</option>
                    </select>
                    @error('spesialis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon / Kontak PIC</label>
                <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon') }}" placeholder="Contoh: 021-8899123 / 0812xxx">
                @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat lokasi bengkel...">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Bengkel</button>
            <a href="{{ route('workshops.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection