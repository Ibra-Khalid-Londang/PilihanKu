<x-app-layout>
    <x-slot name="header">Profil akun</x-slot><x-page-head title="Profil akun" />
    <div class="profile-sections">
        @foreach (['update-profile-information-form', 'update-password-form', 'delete-user-form'] as $section)
            <div class="panel">@include('profile.partials.' . $section)</div>
        @endforeach
    </div>
</x-app-layout>
