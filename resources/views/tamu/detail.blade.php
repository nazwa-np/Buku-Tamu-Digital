@extends('layouts.app')
@section('judul', 'Detail Tamu')

@section('konten')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Detail Tamu</h5>
                {!! $tamu->badge_status !!}
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nama</th>
                                <td>{{ $tamu->nama }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $tamu->email }}</td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>{{ $tamu->telepon }}</td>
                            </tr>
                            <tr>
                                <th>Perusahaan</th>
                                <td>{{ $tamu->perusahaan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Tujuan</th>
                                <td>{{ $tamu->tujuan }}</td>
                            </tr>
                            <tr>
                                <th>Yang Ditemui</th>
                                <td>{{ $tamu->orang_yang_ditemui }}</td>
                            </tr>
                            <tr>
                                <th>Waktu Masuk</th>
                                <td>{{ $tamu->waktu_masuk?->format('d M Y, H:i') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Waktu Keluar</th>
                                <td>{{ $tamu->waktu_keluar?->format('d M Y, H:i') ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($tamu->catatan)
                <div class="mt-3">
                    <h6>Catatan:</h6>
                    <p class="bg-light p-3 rounded">{{ $tamu->catatan }}</p>
                </div>
                @endif

                <!-- Perbarui Status Cepat -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6>Perbarui Status Cepat:</h6>
                    <form action="{{ route('tamu.perbarui-status', $tamu) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select" style="width: auto;">
                            <option value="menunggu" {{ $tamu->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="meeting" {{ $tamu->status == 'meeting' ? 'selected' : '' }}>Sedang Meeting</option>
                            <option value="selesai" {{ $tamu->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Perbarui</button>
                    </form>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('tamu.edit', $tamu) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Ubah
                    </a>
                    <a href="{{ route('tamu.beranda') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <form action="{{ route('tamu.destroy', $tamu) }}" method="POST" class="ms-auto"
                          onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
