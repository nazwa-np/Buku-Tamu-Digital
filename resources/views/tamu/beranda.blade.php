@extends('layouts.app')
@section('judul', 'Beranda - Registrasi Tamu')

@section('konten')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2 me-2"></i>Beranda Tamu</h2>
    <a href="{{ route('tamu.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Registrasi Baru
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card kartu-statistik bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Tamu Hari Ini</h6>
                        <h2>{{ $statistik['total_hari_ini'] }}</h2>
                    </div>
                    <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-statistik bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="opacity-75">Menunggu</h6>
                        <h2>{{ $statistik['menunggu'] }}</h2>
                    </div>
                    <i class="bi bi-hourglass-split fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-statistik bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Sedang Meeting</h6>
                        <h2>{{ $statistik['meeting'] }}</h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-statistik bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50">Selesai</h6>
                        <h2>{{ $statistik['selesai'] }}</h2>
                    </div>
                    <i class="bi bi-check-circle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="cari" class="form-control" 
                       placeholder="Cari nama, email, perusahaan..." 
                       value="{{ request('cari') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="meeting" {{ request('status') == 'meeting' ? 'selected' : '' }}>Sedang Meeting</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Perusahaan</th>
                        <th>Tujuan</th>
                        <th>Yang Ditemui</th>
                        <th>Waktu Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar_tamu as $indeks => $tamu)
                    <tr>
                        <td>{{ $daftar_tamu->firstItem() + $indeks }}</td>
                        <td>
                            <strong>{{ $tamu->nama }}</strong><br>
                            <small class="text-muted">{{ $tamu->email }}</small>
                        </td>
                        <td>{{ $tamu->perusahaan ?? '-' }}</td>
                        <td>{{ $tamu->tujuan }}</td>
                        <td>{{ $tamu->orang_yang_ditemui }}</td>
                        <td>{{ $tamu->waktu_masuk?->format('d/m/Y H:i') }}</td>
                        <td>{!! $tamu->badge_status !!}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tamu.show', $tamu) }}" 
                                   class="btn btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('tamu.edit', $tamu) }}" 
                                   class="btn btn-outline-warning" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('tamu.destroy', $tamu) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada data tamu</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $daftar_tamu->links() }}
    </div>
</div>
@endsection
