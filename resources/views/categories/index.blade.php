<x-app-layout>
    <x-slot name="header">Kategori</x-slot>
    <x-page-head title="Kategori" subtitle="Atur pengelompokan produk di katalog publik."><a
            href="{{ route('categories.create') }}" class="btn primary"><x-icon name="plus" size="17" />Tambah
            kategori</a></x-page-head>
    <section class="panel table-panel">
        <div class="table-title">
            <h2>Daftar kategori</h2><span>{{ $categories->count() }} kategori</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama kategori</th>
                        <th>Jumlah produk</th>
                        <th>Alamat katalog</th>
                        <th><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td><a href="{{ route('products.index', ['category' => $cat->id]) }}" class="item-name"><span
                                        class="metric-icon"><x-icon name="layers"
                                            size="17" /></span><b>{{ $cat->name }}</b></a></td>
                            <td>{{ $cat->products_count }} produk</td>
                            <td><a class="text-link" href="{{ route('category.show', $cat->slug) }}">/{{ $cat->slug }}
                                    <x-icon name="upRight" size="13" /></a></td>
                            <td>
                                <div class="row-actions"><a class="icon-btn" href="{{ route('categories.edit', $cat) }}"
                                        aria-label="Edit {{ $cat->name }}"><x-icon name="edit"
                                            size="16" /></a>
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                                        onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button
                                            class="icon-btn danger" aria-label="Hapus {{ $cat->name }}"><x-icon
                                                name="trash" size="16" /></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty<tr>
                            <td colspan="4" class="empty">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
