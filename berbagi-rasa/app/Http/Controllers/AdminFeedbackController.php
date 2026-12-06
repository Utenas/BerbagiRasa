<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminFeedbackController extends Controller
{
    public function index(Request $request)
    {
        [$month, $start, $items] = $this->filtered($request);

        return view('admin.feedback.index', compact('month', 'start', 'items'));
    }

    public function print(Request $request)
    {
        [$month, $start, $items] = $this->filtered($request);

        return Pdf::loadView('admin.feedback.pdf', compact('start', 'items'))
            ->setPaper('a4')
            ->download('laporan-masukan-'.$month.'.pdf');
    }

    public function updateStatus(Request $request, Feedback $feedback): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:new,reviewed,resolved']]);

        $feedback->update($data);

        return back()->with('success', 'Status diperbarui.');
    }

    private function filtered(Request $request): array
    {
        $month = $request->query('bulan');

        if (! is_string($month) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }

        $start = Carbon::createFromFormat('!Y-m', $month);
        $end = $start->copy()->endOfMonth();
        $category = $request->query('kategori');
        $status = $request->query('status');

        $items = Feedback::with('user')
            ->whereBetween('created_at', [$start, $end])
            ->when(in_array($category, ['bug', 'feedback'], true), fn ($q) => $q->where('category', $category))
            ->when(in_array($status, ['new', 'reviewed', 'resolved'], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return [$month, $start, $items];
    }
}
