<x-guest-layout><x-slot name="heading">Buat password baru</x-slot>
    <form class="edit-form" method="POST" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token"
            value="{{ $request->route('token') }}">
        <label for="email">Email akun</label><input id="email" type="email" name="email" required
            value="{{ old('email', $request->email) }}">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="password">Password baru</label><input id="password" type="password" name="password" required
            autocomplete="new-password">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="password_confirmation">Ulangi password baru</label><input id="password_confirmation" type="password"
            name="password_confirmation" required autocomplete="new-password"><button class="btn primary">Simpan
            password</button>
    </form>
</x-guest-layout>
