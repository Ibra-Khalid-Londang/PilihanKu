<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $heading ?? 'Akun' }} | PilihanKu</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="guest-page">
    <header class="guest-nav"><a href="{{ route('welcome') }}"><x-brand /></a><a class="back-link"
            href="{{ route('welcome') }}"><x-icon name="back" size="16" />Katalog</a></header>
    <main class="guest-box">
        <div class="guest-symbol"><x-icon name="bag" size="26" /></div>
        <h1>{{ $heading ?? 'Akun afiliator' }}</h1>{{ $slot }}
    </main>
</body>

</html>
