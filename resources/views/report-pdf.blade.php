<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan performa PilihanKu</title>
    <style>
        @page { margin: 38pt; }
        body { color: #193b33; font: 10pt DejaVu Sans, sans-serif; }
        header { padding-bottom: 12pt; border-bottom: 2pt solid #248268; }
        h1 { font-size: 23pt; margin: 5pt 0; }
        h2 { font-size: 13pt; margin: 16pt 0 6pt; }
        p { margin: 4pt 0; }
        .meta { color: #506a60; font-size: 9pt; }
        table { width: 100%; border-collapse: collapse; font-size: 8pt; }
        th, td { padding: 5pt; border-bottom: .5pt solid #dbe6df; text-align: left; }
        th { background: #e4f1e9; }
        tr { page-break-inside: avoid; }
        thead { display: table-header-group; }
    </style>
</head>
<body>
    <header>
        <strong>PilihanKu</strong>
        <h1>Laporan performa katalog</h1>
        <p class="meta">{{ $date }}</p>
    </header>
    <p>{{ $totalProducts }} produk &nbsp; / &nbsp; {{ $totalCategories }} kategori &nbsp; / &nbsp; {{ $totalClicks }} klik tercatat</p>
    <h2>Produk terpopuler bulan ini</h2>
    <table>
        <thead><tr><th>Peringkat</th><th>Produk</th><th>Klik</th></tr></thead>
        <tbody>
            @forelse ($topProducts as $product)
                <tr><td>{{ $loop->iteration }}</td><td>{{ $product->title }}</td><td>{{ $product->total }}</td></tr>
            @empty
                <tr><td colspan="3">Belum ada klik bulan ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    <h2>Performa seluruh produk</h2>
    <table>
        <thead><tr><th>Produk</th><th>Kategori</th><th>Klik</th><th>Diperbarui</th></tr></thead>
        <tbody>
            @foreach ($allProducts as $product)
                <tr>
                    <td>{{ $product->title }}</td><td>{{ $product->category->name }}</td>
                    <td>{{ $product->click_count }}</td><td>{{ $product->updated_at?->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
