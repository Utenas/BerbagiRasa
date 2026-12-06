<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminBusinessController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $businesses = Business::with('user')
            ->when(in_array($status, ['pending', 'verified', 'rejected'], true), fn ($q) => $q->where('verification_status', $status))
            ->latest()
            ->get();

        return view('admin.businesses.index', compact('businesses', 'status'));
    }

    public function updateStatus(Request $request, Business $business): RedirectResponse
    {
        $data = $request->validate(['verification_status' => ['required', 'in:verified,rejected']]);

        $business->update($data);

        return back()->with('success', 'Status usaha diperbarui.');
    }
}
