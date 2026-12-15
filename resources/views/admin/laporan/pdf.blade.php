<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Antrean SmartQueue</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 18px;
            margin: 0 0 5px;
            color: #1e3a8a;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .judul {
            text-align: center;
            margin: 15px 0;
        }

        .judul h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .informasi {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        .statistik {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .statistik td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            width: 16.66%;
        }

        .statistik strong {
            display: block;
            font-size: 16px;
            margin-top: 5px;
        }

        .tabel {
            width: 100%;
            border-collapse: collapse;
        }

        .tabel th {
            background: #1e40af;
            color: white;
            padding: 8px 5px;
            border: 1px solid #1e40af;
        }

        .tabel td {
            border: 1px solid #ddd;
            padding: 7px 5px;
        }

        .tabel tr:nth-child(even) {
            background: #f8fafc;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }

        .kosong {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    {{-- Kop laporan --}}
    <div class="header">
        <h2>SMARTQUEUE</h2>
        <p>SISTEM INFORMASI ANTREAN RUMAH SAKIT</p>
        <p>Laporan Pengelolaan Antrean Pasien</p>
    </div>

    <div class="judul">
        <h3>LAPORAN ANTREAN PASIEN</h3>
        <p>
            Periode
            {{ \Carbon\Carbon::parse($tanggalMulai)->format('d-m-Y') }}
            sampai
            {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') }}
        </p>
    </div>

    {{-- Informasi laporan --}}
    <div class="informasi">
        <strong>Poli:</strong> {{ $namaPoli }}<br>
        <strong>Tanggal Cetak:</strong>
        {{ now()->format('d-m-Y H:i:s') }}<br>
        <strong>Dicetak Oleh:</strong>
        {{ auth()->user()->name }}
    </div>

    {{-- Statistik --}}
    <table class="statistik">
        <tr>
            <td>
                Total Antrean
                <strong>{{ $totalAntrean }}</strong>
            </td>
            <td>
                Menunggu
                <strong>{{ $menunggu }}</strong>
            </td>
            <td>
                Dipanggil
                <strong>{{ $dipanggil }}</strong>
            </td>
            <td>
                Dilayani
                <strong>{{ $dilayani }}</strong>
            </td>
            <td>
                Selesai
                <strong>{{ $selesai }}</strong>
            </td>
            <td>
                Dilewati
                <strong>{{ $dilewati }}</strong>
            </td>
        </tr>
    </table>

    {{-- Tabel antrean --}}
    <table class="tabel">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="12%">Nomor Antrean</th>
                <th width="25%">Nama Pasien</th>
                <th width="20%">Poli</th>
                <th width="15%">Tanggal</th>
                <th width="13%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($antrians as $index => $antrian)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td class="center">
                        {{ $antrian->nomor_antrean }}
                    </td>

                    <td>
                        {{ $antrian->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $antrian->poli->nama_poli ?? '-' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse(
                            $antrian->tanggal_antrean
                        )->format('d-m-Y') }}
                    </td>

                    <td class="center">
                        {{ ucfirst($antrian->status) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="kosong">
                        Tidak ada data antrean pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh SmartQueue.
    </div>

</body>
</html>
