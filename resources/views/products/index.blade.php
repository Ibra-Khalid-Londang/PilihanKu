<x-app-layout>
    <x-slot name="header">Produk</x-slot>
    <x-page-head title="Produk" subtitle="Kelola foto, kategori, dan tautan marketplace dalam katalog."><a
            class="btn primary" href="{{ route('products.create') }}"><x-icon name="plus" size="17" />Tambah
            produk</a></x-page-head>
    <section class="panel table-panel">
        <form class="filters" method="GET">
            <div class="search-box"><x-icon name="search" size="17" /><input type="search" name="search"
                    value="{{ $search }}" placeholder="Cari nama produk…" aria-label="Cari nama produk"></div>
            <select name="category" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) $cat->id === $category)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="btn secondary">Terapkan</button>
            @if ($search || $category)
                <a class="text-link" href="{{ route('products.index') }}">Reset</a>
            @endif
        </form>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama produk</th>
                        <th>Kategori</th>
                        <th>Klik</th>
                        <th>Pembaruan</th>
                        <th><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $item)
                        <tr>
                            <td><a class="item-name" href="{{ route('products.edit', $item) }}"><span class="thumb">
                                        @if ($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="">
                                        @endif
                                    </span>
                                    <b>{{ $item->title }}</b></a></td>
                            <td><span class="pill">{{ $item->category->name }}</span></td>
                            <td>{{ $item->click_count }}</td>
                            <td>{{ $item->updated_at?->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="row-actions"><a class="icon-btn" href="{{ route('products.edit', $item) }}"
                                        aria-label="Edit {{ $item->title }}"><x-icon name="edit"
                                            size="16" /></a>
                                    <form action="{{ route('products.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari katalog?')">@csrf
                                        @method('DELETE')<button class="icon-btn danger"
                                            aria-label="Hapus {{ $item->title }}"><x-icon name="trash"
                                                size="16" /></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty<tr>
                            <td colspan="5" class="empty">Produk belum ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pager"><span>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari
                {{ $products->total() }} produk</span>
            <div>
                @if ($products->previousPageUrl())
                    <a class="btn secondary" href="{{ $products->previousPageUrl() }}">Sebelumnya</a>
                    @endif @if ($products->hasMorePages())
                        <a class="btn secondary" href="{{ $products->nextPageUrl() }}">Berikutnya <x-icon
                                name="arrow" size="15" /></a>
                    @endif
            </div>
        </div>
    </section>
</x-app-layout>
