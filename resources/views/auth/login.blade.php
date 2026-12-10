<x-guest-layout><x-slot name="heading">Masuk ke PilihanKu</x-slot>
    <p class="guest-intro">Kelola katalog dan pantau aktivitas tautan afiliasimu.</p>
    @if (session('status'))
        <p class="flash">
            {{ session('status') === 'Your password has been reset.' ? 'Password berhasil diperbarui.' : session('status') }}
        </p>
    @endif
    <form class="edit-form" method="POST" action="{{ route('login') }}">@csrf
        <label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}"
            required autofocus autocomplete="username">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="password">Password</label><input type="password" id="password" name="password" required
            autocomplete="current-password">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <div class="auth-options"><label><input type="checkbox" name="remember"> Ingat saya</label><a
                href="{{ route('password.request') }}">Lupa password?</a></div><button class="btn primary">Masuk <x-icon
                name="arrow" size="17" /></button>
    </form>
</x-guest-layout>
