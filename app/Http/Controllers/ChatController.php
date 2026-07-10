<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChatController
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:220'],
        ]);

        ChatMessage::create($validated);

        return back()->with('success', 'Pesan live chat berhasil dikirim.');
    }
}
