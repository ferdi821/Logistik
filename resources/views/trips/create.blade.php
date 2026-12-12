@extends('layouts.sbadmin')

@section('title', 'Catat Perjalanan Baru')

@section('content')
<h1 class="mt-4">Catat Penugasan Perjalanan</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('trips.index') }}">Log Perjalanan</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Keberangkatan Armada</div>
    <div class="card-body">
        <form action="{{ route('trips.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Unit Armada (Status Aktif) <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->plat_nomor }} - {{ $v->merk_tipe }} (KM: {{ number_format($v->odometer_terakhir, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sopir Bertugas</label>
                    <select name="driver_id" class="form-select @error('driver_id') is-invalid @enderror">
                        <option value="">-- Pilih Sopir --</option>
                        @foreach($drivers as $d)
                            <option value="{{ $d->id }}" {{ old('driver_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kota / Lokasi Tujuan <span class="text-danger">*</span></label>
                    <input type="text" name="tujuan" class="form-control @error('tujuan') is-invalid @enderror" value="{{ old('tujuan') }}" placeholder="Contoh: Gudang Cikarang / Pelabuhan Tanjung Priok" required>
                    @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keperluan / Muatan</label>
                    <input type="text" name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" value="{{ old('keperluan') }}" placeholder="Contoh: Pengiriman logistik proyek">
                    @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Berangkat <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_berangkat" class="form-control @error('tanggal_berangkat') is-invalid @enderror" value="{{ old('tanggal_berangkat', date('Y-m-d')) }}" required>
                    @error('tanggal_berangkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Odometer Awal (KM) <span class="text-danger">*</span></label>
                    <input type="number" name="km_awal" class="form-control @error('km_awal') is-invalid @enderror" value="{{ old('km_awal') }}" placeholder="Contoh: 45200" required>
                    @error('km_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Mulai Perjalanan</button>
            <a href="{{ route('trips.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection