<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create()
    {
        $mine = Feedback::where('user_id', auth()->id())->latest()->limit(10)->get();

        return view('feedback.create', compact('mine'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'in:bug,feedback'],
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Feedback::create($data + ['user_id' => auth()->id()]);

        return redirect()->route('feedback.create')->with('success', 'Terima kasih! Laporanmu sudah masuk ke admin.');
    }
}
