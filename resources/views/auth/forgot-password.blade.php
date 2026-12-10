<x-guest-layout>
    <x-slot name="heading">Lupa password?</x-slot>
    <p class="guest-intro">Masukkan email akunmu untuk meminta tautan pemulihan.</p>
    @if (session('status'))
        <p class="flash" role="status">
            {{ config('mail.default') === 'log' ? 'Permintaan diterima. Pada mode lokal, tautan reset tersimpan di log aplikasi.' : 'Tautan reset sudah dikirim ke emailmu.' }}
        </p>
    @endif
    <form class="edit-form" method="POST" action="{{ route('password.email') }}">@csrf<label for="email">Email
            akun</label><input type="email" id="email" name="email" value="{{ old('email') }}" required
            autofocus>
        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <button class="btn primary">Minta tautan reset</button><a class="text-link" href="{{ route('login') }}">Kembali
            ke login</a>
    </form>
</x-guest-layout>
