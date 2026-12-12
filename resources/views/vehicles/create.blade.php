@extends('layouts.sbadmin')

@section('title', 'Tambah Armada')

@section('content')
<h1 class="mt-4">Tambah Armada Baru</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('vehicles.index') }}">Data Armada</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Input Kendaraan</div>
    <div class="card-body">
        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Plat Nomor <span class="text-danger">*</span></label>
                    <input type="text" name="plat_nomor" class="form-control @error('plat_nomor') is-invalid @enderror" value="{{ old('plat_nomor') }}" placeholder="Contoh: B 1234 XYZ" required>
                    @error('plat_nomor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Merk & Tipe Kendaraan <span class="text-danger">*</span></label>
                    <input type="text" name="merk_tipe" class="form-control @error('merk_tipe') is-invalid @enderror" value="{{ old('merk_tipe') }}" placeholder="Contoh: Isuzu Elf NLR 55" required>
                    @error('merk_tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Tahun Pembuatan <span class="text-danger">*</span></label>
                    <input type="number" name="tahun_pembuatan" class="form-control @error('tahun_pembuatan') is-invalid @enderror" value="{{ old('tahun_pembuatan', date('Y')) }}" required>
                    @error('tahun_pembuatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Odometer Terakhir (KM) <span class="text-danger">*</span></label>
                    <input type="number" name="odometer_terakhir" class="form-control @error('odometer_terakhir') is-invalid @enderror" value="{{ old('odometer_terakhir', 0) }}" required>
                    @error('odometer_terakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status Operasional <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="sedang_servis" {{ old('status') == 'sedang_servis' ? 'selected' : '' }}>Sedang Servis</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Sopir Penanggung Jawab (Opsional)</label>
                <select name="driver_id" class="form-select @error('driver_id') is-invalid @enderror">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                            {{ $driver->name }} ({{ $driver->no_hp ?? $driver->email }})
                        </option>
                    @endforeach
                </select>
                @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Data</button>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection