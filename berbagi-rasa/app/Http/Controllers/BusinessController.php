<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BusinessController extends Controller
{
    public function edit()
    {
        $business = auth()->user()->business;

        return view('business.edit', compact('business'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-4.3,-1.2'],
            'longitude' => ['required', 'numeric', 'between:114.2,116.7'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:500'],
            'cover' => ['nullable', 'image', 'max:3072'],
        ], [
            'latitude.between' => 'Lokasi harus berada di wilayah Kalimantan Selatan.',
            'longitude.between' => 'Lokasi harus berada di wilayah Kalimantan Selatan.',
        ]);

        $user = auth()->user();
        $business = $user->business;

        if ($request->hasFile('cover')) {
            if ($business?->cover) {
                Storage::disk('public')->delete($business->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);
        }

        if ($business) {
            if ($business->verification_status === 'rejected') {
                $data['verification_status'] = 'pending';
            }

            $business->update($data);
            $message = 'Profil usaha diperbarui.';
        } else {
            $user->business()->create($data);
            $message = 'Usaha terdaftar! Tunggu verifikasi admin sebelum bisa memposting makanan.';
        }

        return redirect()->route('business.edit')->with('success', $message);
    }

    public function switchMode(Request $request): RedirectResponse
    {
        $mode = $request->validate(['mode' => ['required', 'in:user,umkm']])['mode'];

        if ($mode === 'umkm' && ! auth()->user()->business) {
            return redirect()->route('business.edit')->with('error', 'Daftarkan usahamu dulu.');
        }

        session(['mode' => $mode]);

        return $request->input('from') === 'me' ? redirect()->route('me.show') : redirect()->route('dashboard');
    }
}
