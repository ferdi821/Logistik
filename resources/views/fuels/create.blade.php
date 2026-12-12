@extends('layouts.sbadmin')

@section('title', 'Catat Pengisian BBM')

@section('content')
<h1 class="mt-4">Catat Pengisian BBM</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('fuels.index') }}">Konsumsi BBM</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Transaksi Bahan Bakar</div>
    <div class="card-body">
        <form action="{{ route('fuels.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Armada <span class="text-danger">*</span></label>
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
                    <label class="form-label">Sopir yang Mengisi (Opsional)</label>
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
                <div class="col-md-4">
                    <label class="form-label">Tanggal Pengisian <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_isi" class="form-control @error('tanggal_isi') is-invalid @enderror" value="{{ old('tanggal_isi', date('Y-m-d')) }}" required>
                    @error('tanggal_isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jenis BBM <span class="text-danger">*</span></label>
                    <select name="jenis_bbm" class="form-select @error('jenis_bbm') is-invalid @enderror" required>
                        <option value="Pertalite">Pertalite</option>
                        <option value="Pertamax">Pertamax</option>
                        <option value="Bio Solar">Bio Solar</option>
                        <option value="Dexlite">Dexlite</option>
                        <option value="Pertamina Dex">Pertamina Dex</option>
                    </select>
                    @error('jenis_bbm') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Odometer Saat Isi (KM) <span class="text-danger">*</span></label>
                    <input type="number" name="odometer_saat_isi" class="form-control @error('odometer_saat_isi') is-invalid @enderror" value="{{ old('odometer_saat_isi') }}" placeholder="Contoh: 46150" required>
                    @error('odometer_saat_isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Jumlah Liter <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="liter" class="form-control @error('liter') is-invalid @enderror" value="{{ old('liter') }}" placeholder="Contoh: 35.50" required>
                    @error('liter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Total Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="total_harga" class="form-control @error('total_harga') is-invalid @enderror" value="{{ old('total_harga') }}" placeholder="Contoh: 355000" required>
                    @error('total_harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Catatan BBM</button>
            <a href="{{ route('fuels.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection