@php
    $categoryLabel = ['bug' => 'Bug', 'feedback' => 'Masukan'];
    $statusLabel = ['new' => 'Baru', 'reviewed' => 'Ditinjau', 'resolved' => 'Selesai'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Masukan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2E2A24; }
        h1 { font-size: 18px; margin: 0 0 4px; color: #4A6317; }
        .muted { color: #6b6459; }
        .summary { margin: 14px 0; }
        .summary span { display: inline-block; margin-right: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #6B8E23; color: #fff; text-align: left; padding: 6px; }
        td { border-bottom: 1px solid #D9C3A0; padding: 6px; vertical-align: top; }
    </style>
</head>
<body>
    <h1>Laporan Masukan Bulanan - Berbagi Rasa</h1>
    <div class="muted">Periode: {{ $start->locale('id')->translatedFormat('F Y') }} · Dicetak: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }}</div>

    <div class="summary">
        <span><strong>Total:</strong> {{ $items->count() }}</span>
        <span><strong>Bug:</strong> {{ $items->where('category', 'bug')->count() }}</span>
        <span><strong>Masukan:</strong> {{ $items->where('category', 'feedback')->count() }}</span>
        <span><strong>Selesai:</strong> {{ $items->where('status', 'resolved')->count() }}</span>
    </div>

    @if ($items->isEmpty())
        <p>Tidak ada laporan pada periode ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 4%">No</th>
                    <th style="width: 14%">Tanggal</th>
                    <th style="width: 14%">Pengirim</th>
                    <th style="width: 9%">Jenis</th>
                    <th>Isi</th>
                    <th style="width: 9%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->user?->name ?? '(akun dihapus)' }}</td>
                        <td>{{ $categoryLabel[$item->category] }}</td>
                        <td><strong>{{ $item->title }}</strong><br>{{ $item->message }}</td>
                        <td>{{ $statusLabel[$item->status] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
