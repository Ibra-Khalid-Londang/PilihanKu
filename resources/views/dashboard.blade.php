<x-app-layout>
    <x-slot name="header">Ringkasan</x-slot>
    <x-page-head title="Ringkasan katalog" subtitle="Pantau aktivitas pengunjung dan tautan produkmu.">
        <a class="btn primary" href="{{ route('products.create') }}"><x-icon name="plus" size="17" />Tambah
            produk</a></x-page-head>
    <div class="metrics">
        @foreach ([['Produk aktif', $totalProducts, 'bag'], ['Kategori', $totalCategories, 'layers'], ['Total klik', $totalClicks, 'click'], ['Klik hari ini', $clicksToday, 'trend']] as [$label, $value, $icon])
            <div class="metric"><span class="metric-icon"><x-icon :name="$icon" size="19" /></span>
                <div><span>{{ $label }}</span><strong>{{ number_format($value, 0, ',', '.') }}</strong></div>
            </div>
        @endforeach
    </div>
    <div class="analysis-grid">
        <section class="trend-panel">
            <div class="panel-title">
                <div>
                    <h2>Tren klik</h2>
                    <p>{{ $days->first()['label'] }} – {{ $days->last()['label'] }}</p>
                </div><span class="range-tag">7 hari terakhir</span>
            </div>
            <div class="trend-total">{{ $days->sum('clicks') }} <small>klik</small></div>
            @include('partials.click-chart')
        </section>
        <section class="panel">
            <div class="panel-title">
                <div>
                    <h2>Produk terpopuler</h2>
                    <p>Berdasarkan klik bulan ini</p>
                </div><x-icon name="trend" size="19" />
            </div>
            <div class="rank-list">
                @forelse($topProducts as $row)
                    <a href="{{ route('products.edit', $row->id) }}" class="rank-row"><span
                            class="rank-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span
                            class="thumb">
                            @if ($row->image)
                                <img src="{{ asset('storage/' . $row->image) }}" alt="">
                            @endif
                        </span>
                        <b>{{ $row->title }}</b><span class="rank-value">{{ $row->total }}
                            <small>klik</small></span></a>
                @empty<p class="empty">Belum ada klik bulan ini.</p>
                @endforelse
            </div>
        </section>
        <section class="panel">
            <div class="panel-title">
                <div>
                    <h2>Performa kategori</h2>
                    <p>Kontribusi terhadap klik bulan ini</p>
                </div><x-icon name="layers" size="19" />
            </div>
            @forelse($topCategories as $cat)
                <div class="bar-row">
                    <div><b>{{ $cat->name }}</b><span>{{ $cat->total }} klik</span></div>
                    <div class="bar-track"><i style="width: {{ round((100 * $cat->total) / max(1, $monthClicks), 2) }}%"></i>
                    </div>
                </div>
            @empty<p class="empty">Belum ada klik bulan ini.</p>
            @endforelse
        </section>
        <section class="panel">
            <div class="panel-title">
                <div>
                    <h2>Tautan perlu ditinjau</h2>
                    <p>Lebih dari 7 hari sejak pembaruan</p>
                </div><span class="review-count">{{ $reviewCount }}</span>
            </div>
            @forelse($reviewProducts as $item)
                <a href="{{ route('products.edit', $item) }}" class="review-row"><span class="thumb">
                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="">
                        @endif
                    </span>
                    <span><b>{{ $item->title }}</b><small>{{ $item->updated_at->locale('id')->diffForHumans() }}</small></span><x-icon
                        name="edit" size="15" /></a>
            @empty<p class="empty">Semua tautan sudah ditinjau.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
