<x-guest-layout>
    <x-slot name="heading">Konfirmasi password</x-slot>
    <p class="guest-intro">Masukkan password akun untuk melanjutkan.</p>
    <form class="edit-form" method="POST" action="{{ route('password.confirm') }}">@csrf<label
            for="password">Password</label><input id="password" name="password" type="password" required autofocus
            autocomplete="current-password">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <button class="btn primary">Konfirmasi</button>
    </form>
</x-guest-layout>
