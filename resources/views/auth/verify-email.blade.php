<x-guest-layout><x-slot name="heading">Verifikasi email</x-slot>
    <p class="guest-intro">Buka tautan verifikasi yang dikirim ke alamat email akunmu.</p>
    @if (session('status') === 'verification-link-sent')
        <p class="flash">Tautan verifikasi baru telah dikirim.</p>
    @endif
    <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn primary">Kirim ulang
            verifikasi</button></form>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-link">Keluar</button></form>
</x-guest-layout>
