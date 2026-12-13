<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MeController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $business = $user->business;
        $mode = session('mode') === 'umkm' && $business ? 'umkm' : 'user';

        if ($mode === 'umkm') {
            $ownFood = fn ($q) => $q->where('business_id', $business->id);

            $given = Claim::where('status', 'picked_up')->whereHas('food', $ownFood)->count();
            $stat = $given.' item sudah diberikan';
            $reviews = Review::with('claim.user')->whereHas('claim.food', $ownFood)->latest()->limit(20)->get();
            $history = Claim::with(['food', 'user'])->whereHas('food', $ownFood)->latest()->limit(10)->get();
        } else {
            $saved = Claim::where('user_id', $user->id)->where('status', 'picked_up')->count();
            $stat = $saved.' porsi diselamatkan';
            $reviews = Review::with('claim.food.business')->whereHas('claim', fn ($q) => $q->where('user_id', $user->id))->latest()->limit(20)->get();
            $history = Claim::with('food.business')->where('user_id', $user->id)->latest()->limit(10)->get();
        }

        return view('me.show', compact('user', 'business', 'mode', 'stat', 'reviews', 'history'));
    }

    public function edit()
    {
        return view('me.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bio' => ['nullable', 'string', 'max:160'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = auth()->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return redirect()->route('me.show')->with('success', 'Profil diperbarui.');
    }
}
