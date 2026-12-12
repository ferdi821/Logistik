@extends('layouts.sbadmin')

@section('title', 'Selesaikan Servis')

@section('content')
<h1 class="mt-4">Penyelesaian Servis: {{ $service->vehicle->plat_nomor }}</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Pengajuan & Riwayat Servis</a></li>
    <li class="breadcrumb-item active">Selesaikan Servis</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Input Biaya & Kuitansi Bengkel</div>
    <div class="card-body">
        <form action="{{ route('services.complete.store', $service->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Bengkel Pelaksana <span class="text-danger">*</span></label>
                    <input type="text" name="nama_bengkel" class="form-control @error('nama_bengkel') is-invalid @enderror" value="{{ old('nama_bengkel', $service->nama_bengkel) }}" required>
                    @error('nama_bengkel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Total Biaya Servis (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old('biaya') }}" placeholder="Contoh: 1250000" required>
                    @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Odometer Setelah Servis (KM) <span class="text-danger">*</span></label>
                    <input type="number" name="odometer_terakhir" class="form-control @error('odometer_terakhir') is-invalid @enderror" value="{{ old('odometer_terakhir', $service->vehicle->odometer_terakhir) }}" required>
                    <small class="text-muted">Odometer sebelumnya: {{ number_format($service->vehicle->odometer_terakhir, 0, ',', '.') }} KM</small>
                    @error('odometer_terakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Upload Foto Nota / Kuitansi (JPG/PNG, Maks 2MB)</label>
                    <input type="file" name="foto_nota" class="form-control @error('foto_nota') is-invalid @enderror" accept="image/*">
                    @error('foto_nota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-check-circle me-1"></i> Selesaikan Servis & Aktifkan Unit</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection