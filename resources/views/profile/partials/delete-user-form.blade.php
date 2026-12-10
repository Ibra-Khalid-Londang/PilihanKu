<details @if ($errors->userDeletion->isNotEmpty()) open @endif>
    <summary>Hapus akun</summary>
    <form class="edit-form" method="POST" action="{{ route('profile.destroy') }}"
        onsubmit="return confirm('Hapus akun ini secara permanen?')">@csrf @method('DELETE')
        <label for="delete_password">Konfirmasi password untuk menghapus akun</label><input id="delete_password"
            name="password" type="password" autocomplete="current-password" required>
        @error('password', 'userDeletion')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <div class="form-actions"><button class="btn secondary">Hapus akun secara permanen</button></div>
    </form>
</details>
