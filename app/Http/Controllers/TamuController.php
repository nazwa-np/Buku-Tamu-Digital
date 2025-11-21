<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TamuController extends Controller
{
    public function beranda(Request $request)
    {
        $query = Tamu::query();

        if ($request->has('cari') && $request->cari) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%")
                  ->orWhere('perusahaan', 'like', "%{$cari}%");
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('waktu_masuk', $request->tanggal);
        }

        $daftar_tamu = $query->latest()->paginate(10);

        $statistik = [
            'total_hari_ini' => Tamu::hariIni()->count(),
            'menunggu' => Tamu::where('status', 'menunggu')->count(),
            'meeting' => Tamu::where('status', 'meeting')->count(),
            'selesai' => Tamu::where('status', 'selesai')->count(),
        ];

        return view('tamu.beranda', compact('daftar_tamu', 'statistik'));
    }

    public function create()
    {
        return view('tamu.tambah');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:tamu,email',
            'telepon' => 'required|string|max:20',
            'perusahaan' => 'nullable|string|max:255',
            'tujuan' => 'required|string|max:255',
            'orang_yang_ditemui' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'telepon.required' => 'Nomor telepon wajib diisi',
            'tujuan.required' => 'Tujuan kunjungan wajib diisi',
            'orang_yang_ditemui.required' => 'Nama yang ditemui wajib diisi',
        ]);

        $validasi['waktu_masuk'] = Carbon::now();
        $validasi['status'] = 'menunggu';

        Tamu::create($validasi);

        return redirect()->route('tamu.beranda')
            ->with('sukses', 'Tamu berhasil diregistrasi!');
    }

    public function show(Tamu $tamu)
    {
        return view('tamu.detail', compact('tamu'));
    }

    public function edit(Tamu $tamu)
    {
        return view('tamu.update', compact('tamu'));
    }

    public function update(Request $request, Tamu $tamu)
    {
        $validasi = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:tamu,email,' . $tamu->id,
            'telepon' => 'required|string|max:20',
            'perusahaan' => 'nullable|string|max:255',
            'tujuan' => 'required|string|max:255',
            'orang_yang_ditemui' => 'required|string|max:255',
            'catatan' => 'nullable|string',
            'status' => 'required|in:menunggu,meeting,selesai',
        ]);

        if ($validasi['status'] === 'selesai' && !$tamu->waktu_keluar) {
            $validasi['waktu_keluar'] = Carbon::now();
        }

        $tamu->update($validasi);

        return redirect()->route('tamu.beranda')
            ->with('sukses', 'Data tamu berhasil diperbarui!');
    }

    public function destroy(Tamu $tamu)
    {
        $tamu->delete();

        return redirect()->route('tamu.beranda')
            ->with('sukses', 'Data tamu berhasil dihapus!');
    }

    public function perbaruiStatus(Request $request, Tamu $tamu)
    {
        $validasi = $request->validate([
            'status' => 'required|in:menunggu,meeting,selesai'
        ]);

        $tamu->status = $validasi['status'];

        if ($validasi['status'] === 'selesai') {
            $tamu->waktu_keluar = Carbon::now();
        }

        $tamu->save();

        return back()->with('sukses', 'Status berhasil diperbarui!');
    }

    public function ekspor(Request $request)
    {
        $daftar_tamu = Tamu::query();

        if ($request->tanggal_dari && $request->tanggal_sampai) {
            $daftar_tamu->whereBetween('waktu_masuk', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        $daftar_tamu = $daftar_tamu->get();

        $nama_file = 'data_tamu_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        $callback = function() use ($daftar_tamu) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama', 'Email', 'Telepon', 'Perusahaan', 
                           'Tujuan', 'Yang Ditemui', 'Status', 'Waktu Masuk', 'Waktu Keluar']);

            foreach ($daftar_tamu as $tamu) {
                fputcsv($file, [
                    $tamu->id,
                    $tamu->nama,
                    $tamu->email,
                    $tamu->telepon,
                    $tamu->perusahaan,
                    $tamu->tujuan,
                    $tamu->orang_yang_ditemui,
                    $tamu->status,
                    $tamu->waktu_masuk?->format('Y-m-d H:i:s'),
                    $tamu->waktu_keluar?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
