<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\News;
use App\Models\Program;
use App\Models\SongRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'listenerTotal' => 128,
            'programTotal' => Program::count(),
            'newsTotal' => News::count(),
            'requestTotal' => SongRequest::count(),
            'chatTotal' => ChatMessage::count(),
            'requests' => SongRequest::latest()->take(8)->get(),
            'messages' => ChatMessage::latest()->take(8)->get(),
            'programs' => Program::orderBy('start_time')->take(6)->get(),
        ]);
    }

    public function updateRequestStatus(Request $request, SongRequest $songRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,diputar,ditolak'],
        ]);

        $songRequest->update($validated);

        return back()->with('success', 'Status request lagu diperbarui.');
    }
}
