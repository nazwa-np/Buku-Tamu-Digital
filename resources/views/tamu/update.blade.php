@extends('layouts.app')
@section('judul', 'Ubah Data Tamu')

@section('konten')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Ubah Data Tamu</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tamu.update', $tamu) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama', $tamu->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $tamu->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" 
                                   value="{{ old('telepon', $tamu->telepon) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Perusahaan</label>
                            <input type="text" name="perusahaan" class="form-control" 
                                   value="{{ old('perusahaan', $tamu->perusahaan) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Tujuan</label>
                            <input type="text" name="tujuan" class="form-control" 
                                   value="{{ old('tujuan', $tamu->tujuan) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Yang Ditemui</label>
                            <input type="text" name="orang_yang_ditemui" class="form-control" 
                                   value="{{ old('orang_yang_ditemui', $tamu->orang_yang_ditemui) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="menunggu" {{ $tamu->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="meeting" {{ $tamu->status == 'meeting' ? 'selected' : '' }}>Sedang Meeting</option>
                                <option value="selesai" {{ $tamu->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $tamu->catatan) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg me-1"></i> Perbarui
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
