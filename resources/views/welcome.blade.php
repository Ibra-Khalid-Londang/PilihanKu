<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Katalog produk | PilihanKu</title>
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('pilihanku-theme') || (localStorage.getItem(
                'color-theme') === 'dark' ? 'dark' : 'light');
        } catch {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="store"><a class="skip" href="#koleksi">Lewati ke koleksi</a>
    <header class="store-nav">
        <div class="store-width"><a href="{{ route('welcome') }}"><x-brand /></a>
            <div class="store-tools">
                <button class="icon-btn" id="theme-toggle" aria-label="Ganti tema" title="Ganti tema"><x-icon
                        name="moon" /></button>
                <a class="btn secondary" href="{{ auth()->check() ? route('dashboard') : route('login') }}"><x-icon
                        name="user" size="16" /> {{ auth()->check() ? 'Dashboard' : 'Masuk admin' }}</a>
            </div>
        </div>
    </header>
    <main class="store-width">
        @if ($featured->isNotEmpty())
            <section class="store-hero">
                <div class="hero-copy">
                    <h1>Pilihan untuk<br> sehari-hari.</h1>
                    <p>Temukan produk pilihan dari berbagai kategori, lalu lihat langsung di marketplace.</p>
                    <a class="btn mint" href="#koleksi">Jelajahi koleksi <x-icon name="down" size="16" /></a>
                </div>
                <div class="hero-picks" aria-label="Produk yang banyak dilihat">
                    @foreach ($featured as $item)
                        <a class="pick pick-{{ $loop->index }}" href="{{ route('product.visit', $item) }}"
                            target="_blank" rel="noopener sponsored" aria-label="Lihat {{ $item->title }}"><img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt=""><span>{{ $item->category->name }} <x-icon name="upRight"
                                    size="13" /></span></a>
                    @endforeach
                </div>
            </section>
        @endif
        <section id="koleksi" class="collection">
            <div class="collection-head">
                <div>@php($collectionTitle = $slug !== '' ? $categories->firstWhere('slug', $slug)?->name ?? 'Koleksi produk' : 'Koleksi produk')
                    @if ($featured->isEmpty())
                        <h1>{{ $collectionTitle }}</h1>
                    @else
                        <h2>{{ $collectionTitle }}</h2>
                    @endif
                    <span class="count-line">{{ $products->count() }}
                        produk{{ $search ? ' untuk “' . $search . '”' : '' }}</span>
                </div>
                <form action="{{ route('welcome') }}" class="search-box">
                    @if ($slug)
                        <input type="hidden" name="category" value="{{ $slug }}">
                    @endif
                    <x-icon name="search" size="18" />
                    <input type="search" name="search" value="{{ $search }}" aria-label="Cari produk"
                        placeholder="Cari produk…"><button aria-label="Jalankan pencarian"><x-icon name="arrow"
                            size="16" /></button>
                </form>
            </div>
            <nav class="chips" aria-label="Filter kategori">
                <a @class(['chip', 'active' => $slug === ''])
                    href="{{ route('welcome', array_filter(['search' => $search])) }}">Semua</a>
                @foreach ($categories as $cat)
                    <a @class(['chip', 'active' => $slug === $cat->slug])
                        href="{{ route('welcome', array_filter(['category' => $cat->slug, 'search' => $search])) }}">{{ $cat->name }}</a>
                @endforeach
            </nav>
            <div class="product-grid">
                @forelse($products as $item)
                    <a class="store-product" href="{{ route('product.visit', $item) }}" target="_blank"
                        rel="noopener sponsored">
                        <div class="product-photo">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt=""
                                @if ($loop->index > 7) loading="lazy" @endif>@else<x-icon name="bag"
                                    size="44" />
                            @endif
                        </div>
                        <div class="product-info">
                            <div><span>{{ $item->category->name }}</span>
                                <h3>{{ $item->title }}</h3>
                            </div><i><x-icon name="upRight" size="17" /></i>
                        </div>
                    </a>
                @empty<div class="empty">
                        <h3>Produk belum ditemukan</h3><a href="{{ route('welcome') }}">Lihat semua produk</a>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
    <footer class="store-footer store-width"><x-brand /><a href="#koleksi">Kembali ke koleksi ↑</a></footer>
</body>

</html>
