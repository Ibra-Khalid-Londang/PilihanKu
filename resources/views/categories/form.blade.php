<x-app-layout><x-slot name="header">Kategori</x-slot>
    <a class="back-link" href="{{ route('categories.index') }}"><x-icon name="back" size="16" /> Semua kategori</a>
    <x-page-head :title="$category->exists ? 'Edit kategori' : 'Tambah kategori'" />
    <form class="panel edit-form" method="POST"
        action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">@csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <label for="name">Nama kategori</label><input id="name" name="name"
            value="{{ old('name', $category->name) }}" maxlength="255" required autofocus>
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <div class="form-actions"><a href="{{ route('categories.index') }}" class="btn secondary">Batal</a><button
                class="btn primary">Simpan kategori</button></div>
    </form>
</x-app-layout>
