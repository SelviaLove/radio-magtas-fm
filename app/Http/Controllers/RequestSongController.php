<?php

namespace App\Http\Controllers;

use App\Models\SongRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestSongController
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'song_title' => ['required', 'string', 'max:120'],
            'artist' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:300'],
        ]);

        SongRequest::create($validated + ['status' => 'baru']);

        return back()->with('success', 'Request lagu berhasil dikirim. Terima kasih sudah ikut meramaikan siaran!');
    }
}
