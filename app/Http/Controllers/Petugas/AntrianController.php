<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Mengambil Poli yang ditugaskan kepada petugas
        $daftarPoli = $user->polis()->get();

        $poliIds = $daftarPoli->pluck('id');

        // Antrean hari ini
        $query = Antrian::with(['user', 'poli'])
            ->whereIn('poli_id', $poliIds)
            ->whereDate('tanggal_antrean', now()->toDateString());

        // Filter Poli
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $antrians = $query
            ->orderBy('nomor_antrean', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.antrian.index', compact(
            'antrians',
            'daftarPoli'
        ));
    }


    // MEMANGGIL PASIEN
    public function panggil(Antrian $antrian)
    {
        return $this->ubahStatus(
            $antrian,
            Antrian::STATUS_DIPANGGIL,
            [Antrian::STATUS_MENUNGGU],
            'Pasien berhasil dipanggil.'
        );
    }

    // MEMULAI PELAYANAN
    public function mulaiLayanan(Antrian $antrian)
    {
        return $this->ubahStatus(
            $antrian,
            Antrian::STATUS_DILAYANI,
            [Antrian::STATUS_DIPANGGIL],
            'Pelayanan pasien berhasil dimulai.'
        );
    }

    // MENYELESAIKAN ANTREAN
    public function selesai(Antrian $antrian)
    {
        return $this->ubahStatus(
            $antrian,
            Antrian::STATUS_SELESAI,
            [Antrian::STATUS_DILAYANI],
            'Antrean pasien berhasil diselesaikan.'
        );
    }

    // MELEWATI ANTREAN
    public function lewati(Antrian $antrian)
    {
        return $this->ubahStatus(
            $antrian,
            Antrian::STATUS_DILEWATI,
            [
                Antrian::STATUS_MENUNGGU,
                Antrian::STATUS_DIPANGGIL,
            ],
            'Antrean pasien berhasil dilewati.'
        );
    }

    // PROSES PERUBAHAN STATUS
    private function ubahStatus(
        Antrian $antrian,
        string $statusBaru,
        array $statusDiizinkan,
        string $pesan
    ) {
        DB::transaction(function () use (
            $antrian,
            $statusBaru,
            $statusDiizinkan
        ) {
            $data = Antrian::whereKey($antrian->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user = auth()->user();

            // Pastikan petugas ditugaskan pada Poli tersebut
            abort_unless(
                $user->polis()
                    ->whereKey($data->poli_id)
                    ->exists(),
                403,
                'Anda tidak memiliki akses ke antrean Poli ini.'
            );

            // Pastikan antrean merupakan antrean hari ini
            abort_unless(
                $data->tanggal_antrean->isToday(),
                403,
                'Antrean ini bukan antrean hari ini.'
            );

            // Validasi perubahan status
            abort_unless(
                in_array($data->status, $statusDiizinkan, true),
                422,
                'Status antrean tidak dapat diubah ke kondisi tersebut.'
            );

            $data->status = $statusBaru;

            // Catat waktu pemanggilan
            if ($statusBaru === Antrian::STATUS_DIPANGGIL) {
                $data->waktu_dipanggil = now();
            }

            // Catat waktu penyelesaian
            if ($statusBaru === Antrian::STATUS_SELESAI) {
                $data->waktu_selesai = now();
            }

            $data->save();
        });

        return redirect()
            ->route('petugas.antrian.index')
            ->with('success', $pesan);
    }

}
