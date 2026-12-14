<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Claim;
use App\Models\Food;
use App\Models\Review;
use App\Support\BlobStorage;
use Illuminate\Http\Request;

class UserFoodController extends Controller
{
    public function index(Request $request)
    {
        Claim::releaseExpired();

        $keyword = trim((string) $request->query('q', ''));
        $type = $request->query('type');

        $foods = Food::available()
            ->with('business')
            ->whereHas('business', fn ($q) => $q->where('verification_status', 'verified'))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', '%'.$keyword.'%')
                        ->orWhereHas('business', fn ($b) => $b->where('name', 'like', '%'.$keyword.'%'));
                });
            })
            ->when(in_array($type, ['food', 'drink'], true), fn ($q) => $q->where('type', $type))
            ->orderBy('pickup_deadline')
            ->get();

        $lat = $request->query('lat');
        $lng = $request->query('lng');

        if (is_numeric($lat) && is_numeric($lng)) {
            foreach ($foods as $food) {
                $food->setAttribute('distance_km', $this->distanceKm((float) $lat, (float) $lng, (float) $food->business->latitude, (float) $food->business->longitude));
            }

            $foods = $foods->sortBy('distance_km')->values();
        }

        return view('user.home', compact('foods', 'keyword', 'type'));
    }

    public function map()
    {
        Claim::releaseExpired();

        $businesses = Business::where('verification_status', 'verified')
            ->whereHas('foods', fn ($q) => $q->available())
            ->with(['foods' => fn ($q) => $q->available()])
            ->get()
            ->map(fn ($b) => [
                'name' => $b->name,
                'address' => $b->address,
                'lat' => (float) $b->latitude,
                'lng' => (float) $b->longitude,
                'url' => route('user.business.show', $b),
                'foods' => $b->foods->map(fn ($f) => [
                    'name' => $f->name,
                    'left' => $f->quantity_left,
                    'photo' => $f->photo ? BlobStorage::url($f->photo) : null,
                ])->values(),
            ])
            ->values();

        return view('user.map', compact('businesses'));
    }

    public function showBusiness(Business $business)
    {
        abort_unless($business->verification_status === 'verified', 404);

        $given = Claim::where('status', 'picked_up')
            ->whereHas('food', fn ($q) => $q->where('business_id', $business->id))
            ->count();

        $foods = $business->foods()->available()->orderBy('pickup_deadline')->get();

        $reviewQuery = Review::whereHas('claim.food', fn ($q) => $q->where('business_id', $business->id));
        $average = (clone $reviewQuery)->whereNotNull('rating')->avg('rating');
        $reviews = $reviewQuery->with('claim.user')->latest()->limit(20)->get();

        return view('user.business.show', compact('business', 'given', 'foods', 'reviews', 'average'));
    }

    private function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371 * 2 * asin(min(1, sqrt($a)));
    }
}
