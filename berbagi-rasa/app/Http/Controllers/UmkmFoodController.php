<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Support\BlobStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UmkmFoodController extends Controller
{
    public function index()
    {
        $business = auth()->user()->business;

        if ($business) {
            Food::releaseExpired($business->id);
        }

        $foods = $business ? $business->foods()->latest()->get() : collect();

        return view('umkm.foods.index', compact('business', 'foods'));
    }

    public function create()
    {
        $business = auth()->user()->business;

        if (! $business || $business->verification_status !== 'verified') {
            return redirect()->route('umkm.foods.index');
        }

        return view('umkm.foods.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $business = auth()->user()->business;
        abort_unless($business && $business->verification_status === 'verified', 403, 'Usahamu belum diverifikasi admin.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:food,drink'],
            'photo' => ['required', 'image', 'max:2048'],
            'quantity_total' => ['required', 'integer', 'min:1', 'max:999'],
            'note' => ['nullable', 'string', 'max:500'],
            'pickup_deadline' => ['required', 'date', 'after:now'],
        ]);

        $data['photo'] = BlobStorage::putUploadedFile($request->file('photo'), 'foods');
        $data['quantity_left'] = $data['quantity_total'];

        $business->foods()->create($data);

        return redirect()->route('umkm.foods.index')->with('success', 'Makanan berhasil diposting.');
    }

    public function close(Food $food): RedirectResponse
    {
        $business = auth()->user()->business;
        abort_unless($business && $food->business_id === $business->id, 403);

        $food->update(['status' => 'closed']);

        return back()->with('success', 'Postingan ditutup.');
    }
}
