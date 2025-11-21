@extends('layouts.app')
@section('judul', 'Registrasi Tamu Baru')

@section('konten')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Formulir Registrasi Tamu</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tamu.store') }}" method="POST">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" 
                                   value="{{ old('telepon') }}" required>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Perusahaan/Instansi</label>
                            <input type="text" name="perusahaan" class="form-control" value="{{ old('perusahaan') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tujuan Kunjungan <span class="text-danger">*</span></label>
                            <select name="tujuan" class="form-select @error('tujuan') is-invalid @enderror" required>
                                <option value="">-- Pilih Tujuan --</option>
                                <option value="Meeting" {{ old('tujuan') == 'Meeting' ? 'selected' : '' }}>Meeting</option>
                                <option value="Interview" {{ old('tujuan') == 'Interview' ? 'selected' : '' }}>Interview</option>
                                <option value="Pengiriman" {{ old('tujuan') == 'Pengiriman' ? 'selected' : '' }}>Pengiriman</option>
                                <option value="Kunjungan" {{ old('tujuan') == 'Kunjungan' ? 'selected' : '' }}>Kunjungan</option>
                                <option value="Lainnya" {{ old('tujuan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('tujuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yang Akan Ditemui <span class="text-danger">*</span></label>
                            <input type="text" name="orang_yang_ditemui" 
                                   class="form-control @error('orang_yang_ditemui') is-invalid @enderror" 
                                   value="{{ old('orang_yang_ditemui') }}" required>
                            @error('orang_yang_ditemui')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Simpan
                        </button>
                        <a href="{{ route('tamu.beranda') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
