<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Program;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['day' => 'Senin', 'title' => 'Morning Vibes', 'host' => 'Kak Dinda', 'start_time' => '06:00', 'end_time' => '10:00', 'description' => 'Musik pembuka hari, kabar kampus, dan motivasi pagi.', 'is_on_air' => true],
            ['day' => 'Senin', 'title' => 'Info Siang', 'host' => 'Kak Rian', 'start_time' => '10:00', 'end_time' => '12:00', 'description' => 'Rangkuman informasi terkini dan agenda komunitas.'],
            ['day' => 'Senin', 'title' => 'Request Time', 'host' => 'Kak Ayu', 'start_time' => '12:00', 'end_time' => '14:00', 'description' => 'Sesi request lagu dan salam pendengar.'],
            ['day' => 'Senin', 'title' => 'Santai Sore', 'host' => 'Kak Fajar', 'start_time' => '14:00', 'end_time' => '16:00', 'description' => 'Obrolan ringan, lagu santai, dan cerita pendengar.'],
            ['day' => 'Senin', 'title' => 'Hits Update', 'host' => 'Kak Rina', 'start_time' => '16:00', 'end_time' => '18:00', 'description' => 'Lagu populer dan kabar musik terbaru.'],
        ];

        foreach (['Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day) {
            foreach ($programs as $program) {
                $program['day'] = $day;
                $program['is_on_air'] = false;
                Program::create($program);
            }
        }

        foreach ($programs as $program) {
            Program::create($program);
        }

        News::insert([
            [
                'title' => 'MAGTAS FM Gelar Talkshow Inspiratif Bersama Komunitas',
                'category' => 'Kegiatan',
                'excerpt' => 'Talkshow pekan ini membahas kreativitas anak muda, radio kampus, dan peran komunitas lokal.',
                'image_url' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=900&q=80',
                'published_at' => now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Update Jadwal Siaran Selama Bulan Ramadhan',
                'category' => 'Informasi',
                'excerpt' => 'Ada penyesuaian jam siaran spesial sore dan malam selama Ramadhan.',
                'image_url' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=900&q=80',
                'published_at' => now()->subDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ikuti Kuis Seru Berhadiah Merchandise Eksklusif',
                'category' => 'Event',
                'excerpt' => 'Pendengar bisa ikut kuis live melalui chat dan request lagu favorit.',
                'image_url' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=900&q=80',
                'published_at' => now()->subDays(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Gallery::insert([
            ['title' => 'Workshop Penyiaran', 'image_url' => 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=80', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Kunjungan Studio', 'image_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Podcast Komunitas', 'image_url' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Live Event MAGTAS', 'image_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80', 'created_at' => now(), 'updated_at' => now()],
        ]);

        ChatMessage::insert([
            ['name' => 'Rina Sari', 'message' => 'Halo kak, lagu request tadi bagus banget!', 'created_at' => now()->subMinutes(12), 'updated_at' => now()->subMinutes(12)],
            ['name' => 'Fajar Ramadhan', 'message' => 'Sukses terus MAGTAS FM.', 'created_at' => now()->subMinutes(8), 'updated_at' => now()->subMinutes(8)],
            ['name' => 'Ayu Lestari', 'message' => 'Salam dari Pendopo!', 'created_at' => now()->subMinutes(5), 'updated_at' => now()->subMinutes(5)],
        ]);
    }
}
