<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClaimController extends Controller
{
    public function index()
    {
        Claim::releaseExpired();

        $claims = auth()->user()->claims()
            ->with('food.business', 'review')
            ->latest()
            ->get();

        return view('user.claims.index', compact('claims'));
    }

    public function store(Food $food): RedirectResponse
    {
        Claim::releaseExpired();

        $user = auth()->user();

        if ($user->isBlockedFromClaiming()) {
            return back()->with('error', 'Klaim kamu sedang dijeda sampai '.$user->claim_blocked_until->format('d M Y, H:i').'.');
        }

        return DB::transaction(function () use ($food, $user) {
            $food = Food::with('business')->lockForUpdate()->findOrFail($food->id);

            if (
                $food->status !== 'available'
                || $food->quantity_left < 1
                || $food->pickup_deadline->isPast()
                || $food->business->verification_status !== 'verified'
            ) {
                return back()->with('error', 'Maaf, makanan ini sudah tidak tersedia.');
            }

            if ($food->business->user_id === $user->id) {
                return back()->with('error', 'Kamu tidak bisa mengklaim makanan dari usahamu sendiri.');
            }

            $hasActiveSameType = Claim::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereHas('food', fn ($q) => $q->where('type', $food->type))
                ->exists();

            if ($hasActiveSameType) {
                $label = $food->type === 'food' ? 'makanan' : 'minuman';

                return back()->with('error', "Kamu masih punya klaim aktif untuk $label. Selesaikan atau batalkan dulu.");
            }

            $expires = now()->addMinutes(30);

            if ($food->pickup_deadline->lt($expires)) {
                $expires = $food->pickup_deadline->copy();
            }

            if ($food->business->close_time) {
                $close = Carbon::parse(today()->toDateString().' '.$food->business->close_time);

                if ($close->isFuture() && $close->lt($expires)) {
                    $expires = $close;
                }
            }

            Claim::create([
                'food_id' => $food->id,
                'user_id' => $user->id,
                'code' => $this->newCode(),
                'status' => 'active',
                'expires_at' => $expires,
            ]);

            $food->quantity_left--;

            if ($food->quantity_left === 0) {
                $food->status = 'sold_out';
            }

            $food->save();

            return redirect()->route('user.claims.index')->with('success', 'Klaim berhasil! Tunjukkan kode ke penjual sebelum waktu habis.');
        });
    }

    public function cancel(Claim $claim): RedirectResponse
    {
        abort_unless($claim->user_id === auth()->id(), 403);

        DB::transaction(function () use ($claim) {
            $claim = Claim::with('food')->lockForUpdate()->findOrFail($claim->id);

            if ($claim->status === 'active') {
                $claim->update(['status' => 'cancelled']);
                $claim->food->returnStock();
            }
        });

        return back()->with('success', 'Klaim dibatalkan.');
    }

    private function newCode(): string
    {
        do {
            $code = Str::upper(Str::random(6));
        } while (Claim::where('code', $code)->exists());

        return $code;
    }
}
