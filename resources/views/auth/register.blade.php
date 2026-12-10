<x-guest-layout><x-slot name="heading">Buat akun</x-slot>
    <form class="edit-form" method="POST" action="{{ route('register') }}">@csrf
        <label for="name">Nama</label><input id="name" name="name" value="{{ old('name') }}" required
            autocomplete="name">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="email">Email</label><input id="email" type="email" name="email"
            value="{{ old('email') }}" required autocomplete="username">
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="password">Password</label><input id="password" type="password" name="password" required
            autocomplete="new-password">
        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <label for="password_confirmation">Ulangi password</label><input id="password_confirmation" type="password"
            name="password_confirmation" required autocomplete="new-password">
        <button class="btn primary">Buat akun</button><a class="text-link" href="{{ route('login') }}">Sudah punya akun?
            Masuk</a>
    </form>
</x-guest-layout>
