<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $business->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2E2A24; }
        h1 { font-size: 18px; margin: 0 0 4px; color: #4A6317; }
        .muted { color: #6b6459; }
        .summary { margin: 14px 0; }
        .summary span { display: inline-block; margin-right: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #6B8E23; color: #fff; text-align: left; padding: 6px; }
        td { border-bottom: 1px solid #D9C3A0; padding: 6px; }
    </style>
</head>
<body>
    <h1>Laporan {{ ucfirst($period) }} - {{ $business->name }}</h1>
    <div class="muted">Periode: {{ $label }} · Dicetak: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }}</div>

    <div class="summary">
        <span><strong>Postingan:</strong> {{ $summary['posts'] }}</span>
        <span><strong>Porsi diposting:</strong> {{ $summary['portions'] }}</span>
        <span><strong>Klaim:</strong> {{ $summary['claims'] }}</span>
        <span><strong>Diambil:</strong> {{ $summary['picked_up'] }}</span>
        <span><strong>Tidak datang:</strong> {{ $summary['no_show'] }}</span>
        <span><strong>Batal/kedaluwarsa:</strong> {{ $summary['other'] }}</span>
    </div>

    @if ($claims->isEmpty())
        <p>Tidak ada klaim pada periode ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 20%">Tanggal klaim</th>
                    <th>Makanan/Minuman</th>
                    <th style="width: 22%">Pengambil</th>
                    <th style="width: 16%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($claims as $claim)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $claim->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $claim->food->name }}</td>
                        <td>{{ $claim->user->name }}</td>
                        <td>{{ $statusLabel[$claim->status] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
