@extends('layouts.sbadmin')

@section('title', 'Input Servis Baru')

@section('content')
<h1 class="mt-4">Input Pengajuan / Catatan Servis</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Pengajuan & Riwayat Servis</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Form Servis Armada</div>
    <div class="card-body">
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Kendaraan <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Unit Armada --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->plat_nomor }} - {{ $v->merk_tipe }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Masuk Servis <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_servis" class="form-control @error('tanggal_servis') is-invalid @enderror" value="{{ old('tanggal_servis', date('Y-m-d')) }}" required>
                    @error('tanggal_servis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jenis Servis <span class="text-danger">*</span></label>
                    <select name="jenis_servis" class="form-select @error('jenis_servis') is-invalid @enderror" required>
                        <option value="rutin" {{ old('jenis_servis') == 'rutin' ? 'selected' : '' }}>Servis Rutin</option>
                        <option value="perbaikan_darurat" {{ old('jenis_servis') == 'perbaikan_darurat' ? 'selected' : '' }}>Perbaikan Darurat / Kerusakan</option>
                    </select>
                    @error('jenis_servis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Bengkel Tujuan (Opsional)</label>
                <select name="nama_bengkel" class="form-select @error('nama_bengkel') is-invalid @enderror">
                    <option value="">-- Pilih Mitra Bengkel --</option>
                    @foreach(\App\Models\Workshop::orderBy('nama_bengkel')->get() as $ws)
                        <option value="{{ $ws->nama_bengkel }}" {{ old('nama_bengkel') == $ws->nama_bengkel ? 'selected' : '' }}>
                            {{ $ws->nama_bengkel }} ({{ $ws->spesialis }})
                        </option>
                    @endforeach
                </select>
                @error('nama_bengkel') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Keluhan / Detail Pekerjaan <span class="text-danger">*</span></label>
                <textarea name="keluhan_atau_detail" rows="3" class="form-control @error('keluhan_atau_detail') is-invalid @enderror" placeholder="Jelaskan detail kerusakan atau item servis..." required>{{ old('keluhan_atau_detail') }}</textarea>
                @error('keluhan_atau_detail') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection