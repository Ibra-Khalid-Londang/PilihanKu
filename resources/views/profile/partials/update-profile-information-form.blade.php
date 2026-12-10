<div class="panel-title">
    <h2>Informasi akun</h2>
</div>
<form class="edit-form" method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
    <label for="name">Nama</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required
        autocomplete="name">
    @error('name')
        <p class="field-error">{{ $message }}</p>
    @enderror
    <label for="email">Email</label><input id="email" name="email" type="email"
        value="{{ old('email', $user->email) }}" required autocomplete="email">
    @error('email')
        <p class="field-error">{{ $message }}</p>
    @enderror
    @if (session('status') === 'profile-updated')
        <p class="flash">Profil berhasil diperbarui.</p>
    @endif
    <div class="form-actions"><button class="btn primary">Simpan profil</button></div>
</form>
@if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
    <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="text-link">Kirim ulang verifikasi
            email</button></form>
@endif
