<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Claim;
use App\Models\Food;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class UmkmReportController extends Controller
{
    private const STATUS = [
        'active' => 'Aktif',
        'picked_up' => 'Sudah diambil',
        'no_show' => 'Tidak datang',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
    ];

    public function index(Request $request)
    {
        return view('umkm.reports.index', $this->build($request) + ['statusLabel' => self::STATUS]);
    }

    public function pdf(Request $request)
    {
        $data = $this->build($request) + ['statusLabel' => self::STATUS];

        return Pdf::loadView('umkm.reports.pdf', $data)
            ->setPaper('a4')
            ->download('laporan-'.Str::slug($data['label']).'.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->build($request);

        $rows = $data['claims']->map(fn ($c) => [
            $c->created_at->format('d/m/Y H:i'),
            $c->food->name,
            $c->food->type === 'food' ? 'Makanan' : 'Minuman',
            $c->user->name,
            self::STATUS[$c->status],
        ])->values()->all();

        return Excel::download(new ReportExport($rows), 'laporan-'.Str::slug($data['label']).'.xlsx');
    }

    private function build(Request $request): array
    {
        $business = auth()->user()->business;
        $period = $request->query('periode') === 'mingguan' ? 'mingguan' : 'bulanan';

        try {
            $date = Carbon::parse($request->query('tanggal', today()->toDateString()));
        } catch (\Throwable) {
            $date = today();
        }

        if ($period === 'mingguan') {
            $start = $date->copy()->startOfWeek(Carbon::MONDAY);
            $end = $date->copy()->endOfWeek(Carbon::SUNDAY);
            $label = $start->locale('id')->translatedFormat('d M').' - '.$end->locale('id')->translatedFormat('d M Y');
        } else {
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $label = $start->locale('id')->translatedFormat('F Y');
        }

        $foods = Food::where('business_id', $business->id)->whereBetween('created_at', [$start, $end])->get();

        $claims = Claim::with(['food', 'user'])
            ->whereHas('food', fn ($q) => $q->where('business_id', $business->id))
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $summary = [
            'posts' => $foods->count(),
            'portions' => $foods->sum('quantity_total'),
            'claims' => $claims->count(),
            'picked_up' => $claims->where('status', 'picked_up')->count(),
            'no_show' => $claims->where('status', 'no_show')->count(),
            'other' => $claims->whereIn('status', ['cancelled', 'expired'])->count(),
        ];

        return compact('business', 'period', 'date', 'label', 'claims', 'summary');
    }
}
