@extends('layouts.sbadmin')

@section('title', 'Input Inspeksi P2H')

@section('content')
<h1 class="mt-4">Form Inspeksi Harian (P2H)</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('inspections.index') }}">Inspeksi Kelaikan</a></li>
    <li class="breadcrumb-item active">Input Cek Harian</li>
</ol>

<div class="card mb-4">
    <div class="card-header">Checklist Pemeriksaan Sebelum Jalan</div>
    <div class="card-body">
        <form action="{{ route('inspections.store') }}" method="POST">
            @csrf
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Unit Armada <span class="text-danger">*</span></label>
                    <select name="vehicle_id" class="form-select @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                {{ $v->plat_nomor }} - {{ $v->merk_tipe }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_inspeksi" class="form-control @error('tanggal_inspeksi') is-invalid @enderror" value="{{ old('tanggal_inspeksi', date('Y-m-d')) }}" required>
                    @error('tanggal_inspeksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-4">
                @foreach([
                    'rem' => 'Sistem Pengereman',
                    'ban' => 'Kondisi Ban & Tekanan Angin',
                    'lampu' => 'Lampu Utama, Rem & Sein',
                    'oli_mesin' => 'Volume & Kondisi Oli Mesin',
                    'air_radiator' => 'Air Radiator & Pendingin'
                ] as $field => $label)
                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 bg-light">
                            <label class="form-label d-block mb-2">{{ $label }}</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="{{ $field }}" id="{{ $field }}_baik" value="baik" checked>
                                <label class="form-check-label text-success fw-semibold" for="{{ $field }}_baik">Baik</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="{{ $field }}" id="{{ $field }}_rusak" value="rusak">
                                <label class="form-check-label text-danger fw-semibold" for="{{ $field }}_rusak">Rusak</label>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-md-4">
                    <div class="border rounded-3 p-3 bg-light">
                        <label class="form-label d-block mb-2">STNK, Buku KIR & Dokumen</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="surat_kendaraan" id="surat_lengkap" value="lengkap" checked>
                            <label class="form-check-label text-primary fw-semibold" for="surat_lengkap">Lengkap</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="surat_kendaraan" id="surat_kurang" value="tidak_lengkap">
                            <label class="form-check-label text-danger fw-semibold" for="surat_kurang">Tidak Lengkap</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" class="form-control" placeholder="Tulis keterangan jika ada komponen aus atau perlu perhatian khusus...">{{ old('catatan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan Hasil Inspeksi</button>
            <a href="{{ route('inspections.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection