<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - MAGTAS FM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark"><i data-lucide="radio-tower"></i></span>
                <span><strong>MAGTAS FM</strong><small>Admin</small></span>
            </a>
            <nav>
                <a class="active" href="#"><i data-lucide="layout-dashboard"></i>Beranda</a>
                <a href="{{ route('home') }}#jadwal"><i data-lucide="calendar-days"></i>Jadwal</a>
                <a href="{{ route('home') }}#request"><i data-lucide="music"></i>Request Lagu</a>
                <a href="{{ route('home') }}#chat"><i data-lucide="messages-square"></i>Live Chat</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button><i data-lucide="log-out"></i>Logout</button></form>
            </nav>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <span class="eyebrow">Dashboard Admin</span>
                    <h1>Kontrol Siaran MAGTAS FM</h1>
                </div>
                <span class="admin-user">Admin</span>
            </header>

            @if (session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif

            <section class="stat-grid">
                <article><span>Total Pendengar</span><strong>{{ $listenerTotal }}</strong><small>Online sekarang</small></article>
                <article><span>Request Lagu</span><strong>{{ $requestTotal }}</strong><small>Total request</small></article>
                <article><span>Berita</span><strong>{{ $newsTotal }}</strong><small>Total berita</small></article>
                <article><span>Live Chat</span><strong>{{ $chatTotal }}</strong><small>Pesan masuk</small></article>
            </section>

            <section class="admin-grid">
                <div class="panel">
                    <h2>Request Lagu Terbaru</h2>
                    <div class="table-list">
                        @forelse ($requests as $request)
                            <div class="admin-row">
                                <div>
                                    <strong>{{ $request->song_title }}</strong>
                                    <small>{{ $request->name }} {{ $request->artist ? '- '.$request->artist : '' }}</small>
                                </div>
                                <form method="post" action="{{ route('admin.requests.status', $request) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()">
                                        @foreach (['baru','diproses','diputar','ditolak'] as $status)
                                            <option value="{{ $status }}" @selected($request->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        @empty
                            <p>Belum ada request lagu.</p>
                        @endforelse
                    </div>
                </div>

                <div class="panel">
                    <h2>Pesan Live Chat</h2>
                    <div class="table-list">
                        @foreach ($messages as $message)
                            <div class="admin-row">
                                <div>
                                    <strong>{{ $message->name }}</strong>
                                    <small>{{ $message->message }}</small>
                                </div>
                                <span>{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
