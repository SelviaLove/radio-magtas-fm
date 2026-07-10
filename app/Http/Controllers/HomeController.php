<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Program;
use Illuminate\View\View;

class HomeController
{
    public function __invoke(): View
    {
        $today = now()->locale('id')->translatedFormat('l');
        $programs = Program::query()
            ->orderByRaw("FIELD(day, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');

        $todayPrograms = $programs->get($today, collect());
        $onAir = Program::query()->where('is_on_air', true)->first() ?? $todayPrograms->first();

        return view('home', [
            'programs' => $programs,
            'todayPrograms' => $todayPrograms,
            'onAir' => $onAir,
            'newsItems' => News::query()->latest('published_at')->take(3)->get(),
            'galleries' => Gallery::query()->latest()->take(4)->get(),
            'messages' => ChatMessage::query()->latest()->take(5)->get()->reverse(),
            'streamUrl' => config('services.radio.stream_url', env('RADIO_STREAM_URL')),
        ]);
    }
}
