<x-app-layout>
    <x-slot name="header">Laporan</x-slot>
    <x-page-head title="Laporan performa" subtitle="Ringkasan klik dan rincian performa produk dalam katalog."><a
            href="{{ route('report.download') }}" class="btn primary"><x-icon name="download" size="17" />Unduh
            PDF</a></x-page-head>
    <div class="metrics metrics-three">
        @foreach ([['Total produk', $totalProducts, 'bag'], ['Kategori', $totalCategories, 'layers'], ['Total klik', $totalClicks, 'click']] as [$label, $value, $icon])
            <div class="metric"><span class="metric-icon"><x-icon :name="$icon" /></span>
                <div><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
            </div>
        @endforeach
    </div>
    <div class="report-grid">
        <section class="panel table-panel">
            <div class="table-title">
                <h2>Performa seluruh produk</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Klik</th>
                            <th>Diperbarui</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allProducts as $p)
                            <tr>
                                <td><a href="{{ route('products.edit', $p) }}" class="item-name"><span class="thumb">
                                            @if ($p->image)
                                                <img src="{{ asset('storage/' . $p->image) }}" alt="">
                                            @endif
                                        </span>
                                        <b>{{ $p->title }}</b></a></td>
                                <td>{{ $p->category->name }}</td>
                                <td>{{ $p->click_count }}</td>
                                <td>{{ $p->updated_at?->format('d/m/Y') }}</td>
                        </tr>@empty<tr>
                                <td colspan="4" class="empty">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="panel short-panel">
            <div class="panel-title">
                <div>
                    <h2>Produk terpopuler</h2>
                    <p>{{ now()->locale('id')->translatedFormat('F Y') }}</p>
                </div>
            </div>
            @forelse($topProducts as $row)
                <div class="report-rank"><span
                        class="rank-num">{{ $loop->iteration }}</span><b>{{ $row->title }}</b><span>{{ $row->total }}
                    klik</span></div>@empty<p class="empty">Belum ada klik bulan ini.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
