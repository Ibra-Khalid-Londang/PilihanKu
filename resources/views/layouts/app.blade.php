<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ strip_tags($header ?? 'Dashboard') }} | PilihanKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="studio">
    <a class="skip" href="#content">Lewati navigasi</a>
    <div class="studio-shell" x-data="{ menu: false }" @keydown.escape.window="menu = false">
        <aside class="side" :class="{ 'side-open': menu }">
            <div class="side-top"><a href="{{ route('dashboard') }}"><x-brand /></a>
                <button class="mobile-toggle icon-btn" aria-label="Tampilkan navigasi" :aria-expanded="menu"
                    @click="menu = !menu"><x-icon name="menu" /></button>
            </div>
            <div class="side-inner">
                <div class="nav-caption">Ruang afiliator</div>
                <nav aria-label="Navigasi admin">
                    @foreach ([['dashboard', 'dashboard', 'grid', 'Ringkasan'], ['products.index', 'products.*', 'bag', 'Produk'], ['categories.index', 'categories.*', 'layers', 'Kategori'], ['report.index', 'report.*', 'report', 'Laporan']] as [$route, $pattern, $icon, $label])
                        <a href="{{ route($route) }}" @class(['side-link', 'current' => request()->routeIs($pattern)])
                            @if (request()->routeIs($pattern)) aria-current="page" @endif><x-icon
                                :name="$icon" />{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="side-bottom">
                    <a class="side-link" href="{{ route('welcome') }}"><x-icon name="external" /> Lihat katalog</a>
                    <a class="side-link" href="{{ route('profile.edit') }}"><x-icon name="user" /> Profil akun</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="side-link"><x-icon
                                name="logout" /> Keluar</button></form>
                </div>
            </div>
        </aside>
        <div class="studio-main">
            <header class="topbar">
                <div class="crumb">PilihanKu <span>/</span> <b>{{ $header ?? 'Ringkasan' }}</b></div>
                <span class="date"><x-icon name="calendar"
                        size="16" />{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
            </header>
            <main class="workspace" id="content">
                @foreach (['success', 'notice'] as $key)
                    @if (session($key))
                        <p class="flash" role="status">{{ session($key) }}</p>
                    @endif
                @endforeach
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
