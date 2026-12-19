<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9.5px; color: #1f2937; margin: 24px 28px; }
        .header { border-bottom: 2px solid #0b1f3a; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 15px; font-weight: bold; color: #0b1f3a; letter-spacing: .5px; }
        .sub { font-size: 9px; color: #64748b; margin-top: 2px; }
        h1 { font-size: 13px; margin: 12px 0 3px; color: #0b1f3a; }
        .meta { font-size: 8.5px; color: #64748b; }
        .cards { width: 100%; margin: 12px 0 14px; border-collapse: separate; border-spacing: 6px 0; }
        .cards td { background: #f4f7fc; border: 1px solid #e6eaf2; padding: 8px 10px; width: 16%; }
        .cards .val { font-size: 14px; font-weight: bold; color: #0b1f3a; }
        .cards .lbl { font-size: 7.5px; color: #64748b; text-transform: uppercase; letter-spacing: .6px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 4px; }
        table.data thead th { background: #0b1f3a; color: #ffffff; font-size: 8px; text-align: left; padding: 6px 5px; text-transform: uppercase; letter-spacing: .4px; }
        table.data tbody td { border-bottom: 1px solid #e6eaf2; padding: 5px; font-size: 8.3px; vertical-align: top; }
        table.data tbody tr:nth-child(even) { background: #f9fbff; }
        .center { text-align: center; }
        .footer { margin-top: 16px; font-size: 7.8px; color: #94a3b8; border-top: 1px solid #e6eaf2; padding-top: 6px; }
        .note { font-size: 8px; color: #475569; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">SIPADU — STMIK DHARMAPALA</div>
        <div class="sub">STMIK Dharmapala Riau • Jl. Samanhudi No. 13, Pekanbaru, Riau</div>
    </div>

    <h1>{{ $title }}</h1>
    <div class="meta">
        {{ $filterLabel }}<br>
        Dicetak {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB oleh {{ $generatedBy }}
    </div>

    <table class="cards">
        <tr>
            <td><div class="val">{{ $summary['total'] }}</div><div class="lbl">Total</div></td>
            <td><div class="val">{{ $summary['selesai'] }}</div><div class="lbl">Selesai</div></td>
            <td><div class="val">{{ $summary['berjalan'] }}</div><div class="lbl">Berjalan</div></td>
            <td><div class="val">{{ $summary['ditolak'] }}</div><div class="lbl">Ditolak</div></td>
            <td><div class="val">{{ $summary['persentase'] }}%</div><div class="lbl">Penyelesaian</div></td>
            <td><div class="val">{{ $summary['rata_hari'] }} hari</div><div class="lbl">Rata-rata</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $index => $cell)
                        <td @class(['center' => $index === 0])>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="center">Tidak ada data pengaduan pada periode/filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="note">
        Catatan: Data identitas pelapor anonim tidak ditampilkan sesuai kebijakan perlindungan pelapor.
    </div>

    <div class="footer">
        Dokumen dihasilkan otomatis oleh SIPADU v1.0 — {{ now()->format('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
