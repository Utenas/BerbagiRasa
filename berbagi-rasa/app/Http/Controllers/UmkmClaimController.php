<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class UmkmClaimController extends Controller
{
    public function index()
    {
        Claim::releaseExpired();

        $business = auth()->user()->business;

        $claims = Claim::with(['food', 'user', 'review'])
            ->whereHas('food', fn ($q) => $q->where('business_id', $business->id))
            ->latest()
            ->get();

        $active = $claims->where('status', 'active');
        $needsMark = $claims->filter(fn ($c) => $c->status === 'expired' && $c->expires_at->gt(now()->subDay()));
        $history = $claims->reject(fn ($c) => $c->status === 'active' || $needsMark->contains('id', $c->id));

        return view('umkm.claims.index', compact('active', 'needsMark', 'history'));
    }

    public function pickup(Claim $claim): RedirectResponse
    {
        $this->ownClaim($claim);

        return DB::transaction(function () use ($claim) {
            $claim = Claim::with('user')->lockForUpdate()->findOrFail($claim->id);

            if ($claim->status !== 'active') {
                return back()->with('error', 'Klaim ini sudah tidak aktif.');
            }

            $claim->update(['status' => 'picked_up', 'picked_up_at' => now()]);
            $claim->user->recordPickup();

            return back()->with('success', 'Ditandai sudah diambil. Terima kasih sudah berbagi!');
        });
    }

    public function noShow(Claim $claim): RedirectResponse
    {
        $this->ownClaim($claim);
        Claim::releaseExpired();

        return DB::transaction(function () use ($claim) {
            $claim = Claim::with('user')->lockForUpdate()->findOrFail($claim->id);

            if ($claim->status !== 'expired' || $claim->expires_at->lt(now()->subDay())) {
                return back()->with('error', 'Klaim ini tidak bisa ditandai tidak datang.');
            }

            $claim->update(['status' => 'no_show']);
            $hours = $claim->user->recordNoShow();

            $message = $hours === 0
                ? 'Ditandai tidak datang. Pengguna menerima peringatan.'
                : "Ditandai tidak datang. Pengguna dijeda klaim selama $hours jam.";

            return back()->with('success', $message);
        });
    }

    private function ownClaim(Claim $claim): void
    {
        $claim->loadMissing('food.business');

        abort_unless($claim->food->business->user_id === auth()->id(), 403);
    }
}
