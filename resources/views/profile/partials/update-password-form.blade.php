<div class="panel-title">
    <h2>Ubah password</h2>
</div>
<form class="edit-form" method="POST" action="{{ route('password.update') }}">@csrf @method('PUT')
    @foreach ([['current_password', 'Password saat ini', 'current-password'], ['password', 'Password baru', 'new-password'], ['password_confirmation', 'Ulangi password baru', 'new-password']] as [$name, $label, $autocomplete])
        <label for="update_{{ $name }}">{{ $label }}</label><input id="update_{{ $name }}"
            type="password" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required>
        @error($name, 'updatePassword')
            <p class="field-error">{{ $message }}</p>
        @enderror
    @endforeach
    @if (session('status') === 'password-updated')
        <p class="flash">Password berhasil diperbarui.</p>
    @endif
    <div class="form-actions"><button class="btn primary">Simpan password</button></div>
</form>
