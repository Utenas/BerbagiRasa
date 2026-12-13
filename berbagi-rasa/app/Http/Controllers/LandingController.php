<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Claim;
use App\Models\Food;

class LandingController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        Claim::releaseExpired();

        $verified = fn ($q) => $q->where('verification_status', 'verified');

        $foods = Food::available()
            ->with('business')
            ->whereHas('business', $verified)
            ->orderBy('pickup_deadline')
            ->limit(6)
            ->get();

        $stats = [
            'portions' => (int) Food::available()->whereHas('business', $verified)->sum('quantity_left'),
            'businesses' => Business::where('verification_status', 'verified')->count(),
            'saved' => Claim::where('status', 'picked_up')->count(),
        ];

        return view('landing', compact('foods', 'stats'));
    }
}
