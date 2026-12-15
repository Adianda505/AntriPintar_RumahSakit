<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Poli;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'poli_id' => ['nullable', 'exists:polis,id'],
        ]);

        $tanggalMulai = $request->tanggal_mulai
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->tanggal_akhir
            ?? now()->toDateString();

        $query = Antrian::with(['user', 'poli'])
            ->whereBetween('tanggal_antrean', [
                $tanggalMulai,
                $tanggalAkhir,
            ]);

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Statistik keseluruhan
        $totalAntrean = (clone $query)->count();

        $menunggu = (clone $query)
            ->where('status', 'menunggu')->count();

        $dipanggil = (clone $query)
            ->where('status', 'dipanggil')->count();

        $dilayani = (clone $query)
            ->where('status', 'dilayani')->count();

        $selesai = (clone $query)
            ->where('status', 'selesai')->count();

        $dilewati = (clone $query)
            ->where('status', 'dilewati')->count();

        // Data grafik berdasarkan Poli
        $laporanPoli = (clone $query)
            ->select('poli_id', DB::raw('COUNT(*) as total'))
            ->with('poli')
            ->groupBy('poli_id')
            ->get();

        // Data tabel laporan
        $antrians = (clone $query)
            ->orderByDesc('tanggal_antrean')
            ->orderBy('nomor_antrean')
            ->paginate(10)
            ->withQueryString();

        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.laporan.index', compact(
            'tanggalMulai',
            'tanggalAkhir',
            'totalAntrean',
            'menunggu',
            'dipanggil',
            'dilayani',
            'selesai',
            'dilewati',
            'laporanPoli',
            'antrians',
            'polis'
        ));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'poli_id' => ['nullable', 'exists:polis,id'],
        ]);

        $tanggalMulai = $request->tanggal_mulai
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $request->tanggal_akhir
            ?? now()->toDateString();

        $query = Antrian::with(['user', 'poli'])
            ->whereBetween('tanggal_antrean', [
                $tanggalMulai,
                $tanggalAkhir,
            ]);

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Ambil seluruh data sesuai filter
        $antrians = (clone $query)
            ->orderBy('tanggal_antrean')
            ->orderBy('nomor_antrean')
            ->get();

        // Hitung statistik
        $totalAntrean = $antrians->count();

        $menunggu = $antrians->where('status', 'menunggu')->count();
        $dipanggil = $antrians->where('status', 'dipanggil')->count();
        $dilayani = $antrians->where('status', 'dilayani')->count();
        $selesai = $antrians->where('status', 'selesai')->count();
        $dilewati = $antrians->where('status', 'dilewati')->count();

        $namaPoli = 'Semua Poli';

        if ($request->filled('poli_id')) {
            $poli = Poli::find($request->poli_id);
            $namaPoli = $poli?->nama_poli ?? 'Poli';
        }

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'antrians',
            'tanggalMulai',
            'tanggalAkhir',
            'namaPoli',
            'totalAntrean',
            'menunggu',
            'dipanggil',
            'dilayani',
            'selesai',
            'dilewati'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download(
            'laporan-antrean-'.$tanggalMulai.'-sampai-'.
            $tanggalAkhir.'.pdf'
        );
    }
}
