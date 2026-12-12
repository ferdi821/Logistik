@extends('layouts.sbadmin')

@section('title', 'Edit Mitra Bengkel')

@section('content')
<h1 class="mt-4">Edit Mitra Bengkel</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('workshops.index') }}">Mitra Bengkel</a></li>
    <li class="breadcrumb-item active">Edit {{ $workshop->nama_bengkel }}</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Ubah Data Bengkel</div>
    <div class="card-body">
        <form action="{{ route('workshops.update', $workshop->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Bengkel <span class="text-danger">*</span></label>
                    <input type="text" name="nama_bengkel" class="form-control @error('nama_bengkel') is-invalid @enderror" value="{{ old('nama_bengkel', $workshop->nama_bengkel) }}" required>
                    @error('nama_bengkel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bidang Spesialis <span class="text-danger">*</span></label>
                    <select name="spesialis" class="form-select @error('spesialis') is-invalid @enderror" required>
                        @foreach(['Umum & Mesin', 'Kaki-kaki & Ban', 'Kelistrikan & AC', 'Body Repair & Cat', 'Dealer Resmi / ATPM'] as $sp)
                            <option value="{{ $sp }}" {{ old('spesialis', $workshop->spesialis) == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                        @endforeach
                    </select>
                    @error('spesialis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon / Kontak PIC</label>
                <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon', $workshop->no_telepon) }}">
                @error('no_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $workshop->alamat) }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Update Bengkel</button>
            <a href="{{ route('workshops.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection