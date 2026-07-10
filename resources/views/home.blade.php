<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MAGTAS FM - Radio Streaming</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <a href="#beranda" class="brand">
                <span class="brand-mark"><i data-lucide="radio-tower"></i></span>
                <span><strong>MAGTAS FM</strong><small>Radio Streaming</small></span>
            </a>
            <nav class="nav">
                <a href="#beranda">Beranda</a>
                <a href="#streaming">Streaming</a>
                <a href="#jadwal">Jadwal</a>
                <a href="#berita">Berita</a>
                <a href="#request">Request</a>
                <a href="#chat">Live Chat</a>
                <a href="#galeri">Galeri</a>
            </nav>
            <a class="login-pill" href="{{ route('login') }}">Login</a>
        </header>

        @if (session('success') || session('error') || $errors->any())
            <div class="flash {{ session('error') || $errors->any() ? 'flash-error' : '' }}">
                {{ session('success') ?? session('error') ?? $errors->first() }}
            </div>
        @endif

        <main>
            <section id="beranda" class="hero panel">
                <div class="hero-copy">
                    <span class="eyebrow">Dengarkan siaran kami secara online</span>
                    <h1>Radio <span>MAGTAS</span> FM</h1>
                    <p>Informasi, hiburan, request lagu, dan interaksi real-time untuk pendengar setia.</p>
                    <div class="hero-actions">
                        <a class="btn primary" href="#streaming"><i data-lucide="play"></i>Dengarkan Sekarang</a>
                        <span class="live-badge"><i data-lucide="radio"></i>Live</span>
                        <span class="listener-badge"><i data-lucide="users"></i>128 Pendengar</span>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="mic"></div>
                    <div class="wave wave-a"></div>
                    <div class="wave wave-b"></div>
                </div>
            </section>

            <section class="feature-grid">
                <article class="feature"><i data-lucide="radio"></i><strong>Streaming</strong><span>Dengarkan siaran langsung.</span></article>
                <article class="feature"><i data-lucide="calendar-days"></i><strong>Jadwal Siaran</strong><span>Lihat program favorit kamu.</span></article>
                <article class="feature"><i data-lucide="music"></i><strong>Request Lagu</strong><span>Kirim lagu dan salam.</span></article>
                <article class="feature"><i data-lucide="messages-square"></i><strong>Live Chat</strong><span>Ngobrol dengan penyiar.</span></article>
                <article class="feature"><i data-lucide="newspaper"></i><strong>Berita Radio</strong><span>Info kegiatan terbaru.</span></article>
            </section>

            <section id="streaming" class="stream-layout">
                <div class="player panel">
                    <div class="section-label">On Air Now</div>
                    <div class="player-brand">MAGTAS FM<small>Live Streaming</small></div>
                    <div class="visualizer" aria-hidden="true">
                        @for ($i = 1; $i <= 44; $i++)
                            <span style="--h: {{ 18 + (($i * 17) % 84) }}px"></span>
                        @endfor
                    </div>
                    <button class="play-button" type="button" data-player-toggle aria-label="Putar radio"><i data-lucide="play"></i></button>
                    <audio data-radio-audio src="{{ $streamUrl }}"></audio>
                    <div class="player-meta">
                        <span class="live-badge"><i data-lucide="radio"></i>Live</span>
                        <span class="listener-badge"><i data-lucide="users"></i>128 Pendengar</span>
                    </div>
                </div>

                <aside class="panel schedule-mini">
                    <h2>Program Selanjutnya</h2>
                    @forelse ($todayPrograms->take(4) as $program)
                        <div class="mini-row">
                            <i data-lucide="clock-3"></i>
                            <span>{{ substr($program->start_time, 0, 5) }} - {{ substr($program->end_time, 0, 5) }}</span>
                            <strong>{{ $program->title }}</strong>
                        </div>
                    @empty
                        <p>Jadwal hari ini belum tersedia.</p>
                    @endforelse
                </aside>

                <aside class="panel now-card">
                    <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=200&q=80" alt="Penyiar">
                    <div>
                        <span>Sedang On Air</span>
                        <strong>{{ $onAir?->title ?? 'Morning Vibes' }}</strong>
                        <small>{{ $onAir ? substr($onAir->start_time, 0, 5).' - '.substr($onAir->end_time, 0, 5) : '06.00 - 10.00' }} WIB</small>
                        <small>Bersama: {{ $onAir?->host ?? 'Kak Dinda' }}</small>
                    </div>
                </aside>

                <aside class="panel studio-card">
                    <h2>Informasi Studio</h2>
                    <p><i data-lucide="phone"></i> WhatsApp: 0812-3456-7890</p>
                    <p><i data-lucide="mail"></i> info@magtasfm.com</p>
                </aside>
            </section>

            <section class="content-grid">
                <div id="jadwal" class="panel schedule">
                    <h2>Jadwal Siaran</h2>
                    <div class="tabs" data-tabs>
                        @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                            <button type="button" class="{{ $loop->first ? 'active' : '' }}" data-tab="{{ $day }}">{{ $day }}</button>
                        @endforeach
                    </div>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                        <div class="tab-panel {{ $loop->first ? 'active' : '' }}" data-panel="{{ $day }}">
                            @foreach (($programs->get($day) ?? collect()) as $program)
                                <div class="program-row">
                                    <span>{{ substr($program->start_time, 0, 5) }} - {{ substr($program->end_time, 0, 5) }}</span>
                                    <strong>{{ $program->title }}</strong>
                                    <small>{{ $program->host }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div id="berita" class="panel news">
                    <h2>Berita Terbaru</h2>
                    <div class="news-grid">
                        @foreach ($newsItems as $news)
                            <article>
                                <img src="{{ $news->image_url }}" alt="{{ $news->title }}">
                                <span>{{ $news->category }}</span>
                                <strong>{{ $news->title }}</strong>
                                <small>{{ $news->published_at?->translatedFormat('d M Y') }}</small>
                            </article>
                        @endforeach
                    </div>
                </div>

                <form id="request" class="panel request-form" method="post" action="{{ route('song-requests.store') }}">
                    @csrf
                    <h2>Request Lagu</h2>
                    <input name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required>
                    <input name="song_title" placeholder="Judul lagu" value="{{ old('song_title') }}" required>
                    <input name="artist" placeholder="Penyanyi" value="{{ old('artist') }}">
                    <textarea name="message" placeholder="Pesan atau salam">{{ old('message') }}</textarea>
                    <button class="btn primary" type="submit"><i data-lucide="send"></i>Kirim Request</button>
                </form>

                <div id="chat" class="panel chat">
                    <h2>Live Chat</h2>
                    <div class="chat-list">
                        @foreach ($messages as $message)
                            <div class="chat-item">
                                <strong>{{ $message->name }}</strong>
                                <span>{{ $message->message }}</span>
                                <small>{{ $message->created_at->format('H:i') }}</small>
                            </div>
                        @endforeach
                    </div>
                    <form method="post" action="{{ route('chat.store') }}" class="chat-form">
                        @csrf
                        <input name="name" placeholder="Nama" required>
                        <input name="message" placeholder="Tulis pesan kamu..." required>
                        <button type="submit" class="btn primary"><i data-lucide="send"></i></button>
                    </form>
                </div>

                <div id="galeri" class="panel gallery">
                    <h2>Galeri Kegiatan</h2>
                    <div class="gallery-grid">
                        @foreach ($galleries as $gallery)
                            <figure>
                                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}">
                                <figcaption>{{ $gallery->title }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <span class="brand-mark"><i data-lucide="radio-tower"></i></span>
            <p>Radio <strong>MAGTAS FM</strong> - Menyampaikan Informasi, Menginspirasi, Menghibur</p>
        </footer>
    </div>
</body>
</html>
