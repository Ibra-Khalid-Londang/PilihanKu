<x-app-layout>
    <x-slot name="header">Produk</x-slot>
    <a class="back-link" href="{{ route('products.index') }}"><x-icon name="back" size="16" /> Semua produk</a>
    <x-page-head :title="$product->exists ? 'Edit produk' : 'Tambah produk'" />
    <form class="panel edit-form" enctype="multipart/form-data" method="POST"
        action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">@csrf @if ($product->exists)
            @method('PUT')
        @endif
        <label for="title">Nama produk</label><input id="title" name="title"
            value="{{ old('title', $product->title) }}" maxlength="255" required>
        @error('title')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="category_id">Kategori</label><select id="category_id" name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="description">Deskripsi <small>Opsional</small></label>
        <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="affiliate_link">Tautan afiliasi</label><input id="affiliate_link" name="affiliate_link"
            type="url" value="{{ old('affiliate_link', $product->affiliate_link) }}" required placeholder="https://">
        @error('affiliate_link')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="image">Foto produk</label>
        @if ($product->image)
            <img class="edit-photo" src="{{ asset('storage/' . $product->image) }}" alt="Foto saat ini">
        @endif
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"
            @required(!$product->exists)><small>Maksimal 2 MB. JPG, PNG, GIF, atau WebP.</small>
        @error('image')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <div class="form-actions"><a class="btn secondary" href="{{ route('products.index') }}">Batal</a><button
                class="btn primary">Simpan produk</button></div>
    </form>
</x-app-layout>
