@extends('layouts.sbadmin')

@section('title', 'Selesaikan Perjalanan')

@section('content')
<h1 class="mt-4">Penyelesaian Perjalanan: {{ $trip->vehicle->plat_nomor }}</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('trips.index') }}">Log Perjalanan</a></li>
    <li class="breadcrumb-item active">Selesaikan</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Input Odometer Kembali ke Pool</div>
    <div class="card-body">
        <form action="{{ route('trips.complete.store', $trip->id) }}" method="POST">
            @csrf
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kembali" class="form-control @error('tanggal_kembali') is-invalid @enderror" value="{{ old('tanggal_kembali', date('Y-m-d')) }}" required>
                    @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Odometer Akhir (KM) <span class="text-danger">*</span></label>
                    <input type="number" name="km_akhir" class="form-control @error('km_akhir') is-invalid @enderror" value="{{ old('km_akhir', $trip->km_awal) }}" required>
                    <small class="text-muted">KM Berangkat: {{ number_format($trip->km_awal, 0, ',', '.') }} KM</small>
                    @error('km_akhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-check-circle me-1"></i> Selesaikan & Update KM Unit</button>
            <a href="{{ route('trips.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection