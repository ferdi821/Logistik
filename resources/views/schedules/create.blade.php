@extends('layouts.sbadmin')

@section('title', 'Tambah Jadwal Berkala')

@section('content')
<h1 class="mt-4">Tambah Jadwal Berkala</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('schedules.index') }}">Jadwal Berkala</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Penjadwalan Armada</div>
    <div class="card-body">
        <form action="{{ route('schedules.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Kendaraan <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Unit Armada --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->plat_nomor }} - {{ $v->merk_tipe }} ({{ number_format($v->odometer_terakhir, 0, ',', '.') }} KM)
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Agenda <span class="text-danger">*</span></label>
                    <select name="jenis_agenda" class="form-select @error('jenis_agenda') is-invalid @enderror" required>
                        <option value="ganti_oli" {{ old('jenis_agenda') == 'ganti_oli' ? 'selected' : '' }}>Ganti Oli (Siklus 3 Bulan / +5.000 KM)</option>
                        <option value="servis_rutin" {{ old('jenis_agenda') == 'servis_rutin' ? 'selected' : '' }}>Servis Rutin (Siklus 6 Bulan)</option>
                        <option value="uji_kir" {{ old('jenis_agenda') == 'uji_kir' ? 'selected' : '' }}>Uji KIR (Siklus 6 Bulan)</option>
                        <option value="pajak_tahunan" {{ old('jenis_agenda') == 'pajak_tahunan' ? 'selected' : '' }}>Pajak Tahunan STNK (Siklus 1 Tahun)</option>
                    </select>
                    @error('jenis_agenda') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_jatuh_tempo" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" value="{{ old('tanggal_jatuh_tempo') }}" required>
                    @error('tanggal_jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Target Odometer / KM (Opsional)</label>
                    <input type="number" name="target_km" class="form-control @error('target_km') is-invalid @enderror" value="{{ old('target_km') }}" placeholder="Contoh: 55000">
                    @error('target_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Jadwal</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection