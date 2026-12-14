<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Support\BlobStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Claim $claim)
    {
        $this->ensureReviewable($claim);

        $claim->load('food.business');

        return view('reviews.create', compact('claim'));
    }

    public function store(Request $request, Claim $claim): RedirectResponse
    {
        $this->ensureReviewable($claim);

        $data = $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if (! $request->filled('rating') && ! $request->filled('comment') && ! $request->hasFile('photo')) {
            return back()->withInput()->with('error', 'Isi minimal satu: bintang, komentar, atau foto.');
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = BlobStorage::putUploadedFile($request->file('photo'), 'reviews');
        }

        $claim->review()->create($data);

        return redirect()->route('user.claims.index')->with('success', 'Terima kasih atas ulasanmu!');
    }

    private function ensureReviewable(Claim $claim): void
    {
        abort_unless($claim->user_id === auth()->id(), 403);
        abort_unless($claim->status === 'picked_up', 403, 'Ulasan hanya untuk makanan yang sudah diambil.');
        abort_if($claim->review()->exists(), 403, 'Kamu sudah mengulas klaim ini.');
    }
}
