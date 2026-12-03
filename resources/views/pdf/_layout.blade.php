<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }} - {{ $nomor }}</title>
    <style>
        @page { margin: 28mm 16mm 24mm 16mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2d25; }
        .kop { position: fixed; top: -22mm; left: 0; right: 0; border-bottom: 2px solid #365b45; padding-bottom: 4px; }
        .kop table { width: 100%; border-collapse: collapse; }
        .kop .nama { font-size: 18px; font-weight: bold; color: #365b45; }
        .kop .alamat { font-size: 8px; color: #6b776e; }
        .kop .nomor { text-align: right; font-size: 8px; color: #44524a; }
        h1 { font-size: 14px; text-align: center; margin: 4px 0 2px; text-transform: uppercase; }
        .sub { text-align: center; font-size: 9px; color: #55635a; margin-bottom: 10px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.data th { background: #e8efe6; border: 1px solid #b9c7bb; padding: 4px 5px; text-align: left; font-size: 9px; }
        table.data td { border: 1px solid #cfd8d0; padding: 4px 5px; vertical-align: top; }
        table.ringkas { border-collapse: collapse; margin-bottom: 12px; }
        table.ringkas td { border: 1px solid #cfd8d0; padding: 5px 10px; text-align: center; }
        table.ringkas .angka { font-size: 14px; font-weight: bold; color: #365b45; }
        h2 { font-size: 11px; margin: 10px 0 4px; color: #365b45; }
        .meta td { padding: 2px 6px 2px 0; vertical-align: top; }
        .ttd { margin-top: 28px; width: 100%; page-break-inside: avoid; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 10px; }
        .ttd .garis { margin-top: 55px; border-top: 1px solid #333; display: inline-block; min-width: 150px; padding-top: 2px; }
        .kosong { text-align: center; color: #777; padding: 14px; }
    </style>
</head>
<body>
    <div class="kop">
        <table>
            <tr>
                <td>
                    <div class="nama">PetHaven</div>
                    <div class="alamat">Sistem Informasi Adopsi Hewan Peliharaan</div>
                </td>
                <td class="nomor">
                    No. Dokumen: <strong>{{ $nomor }}</strong><br>
                    Dicetak: {{ $dicetakPada->translatedFormat('d F Y H:i') }}<br>
                    Oleh: {{ $dicetakOleh }}
                </td>
            </tr>
        </table>
    </div>

    <h1>{{ $judul }}</h1>
    <div class="sub">@isset($periode)Periode: {{ $periode }}@endisset</div>

    @yield('isi')

    @hasSection('tanpa_ttd')
    @else
        <table class="ttd">
            <tr>
                <td>Mengetahui,<br>Admin PetHaven<div class="garis">(............................)</div></td>
                <td>{{ $dicetakPada->translatedFormat('d F Y') }}<br>Petugas Pencetak<div class="garis">{{ $dicetakOleh }}</div></td>
            </tr>
        </table>
    @endif

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font("DejaVu Sans", "normal");
            $teks = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
            $lebar = $fontMetrics->get_text_width($teks, $font, 8);
            $pdf->page_text(($pdf->get_width() - $lebar) / 2, $pdf->get_height() - 40, $teks, $font, 8, [0.35, 0.35, 0.35]);
        }
    </script>
</body>
</html>
