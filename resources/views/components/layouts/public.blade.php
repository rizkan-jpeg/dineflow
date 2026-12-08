@props(['title' => null, 'description' => null])
@php $cartCount = array_sum(session('cart', [])); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}Dapur Lada — DineFlow</title>
    <meta name="description" content="{{ $description ?? 'DineFlow: reservasi meja dan pesan makanan untuk restoran fiktif Dapur Lada. Proyek portofolio dengan data contoh.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper">
<p class="bg-ink px-4 py-1.5 text-center text-[11px] tracking-wide text-paper/60">{{ config('kit.demo_notice') }}</p>
<header class="border-b border-line">
    <div class="mx-auto flex max-w-[1180px] items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="leading-none">
            <span class="block font-display text-2xl font-semibold italic tracking-tight text-brand">Dapur Lada</span>
            <span class="text-[10px] uppercase tracking-[0.25em] text-muted">masakan nusantara · DineFlow</span>
        </a>
        <nav class="flex items-center gap-2 text-sm sm:gap-6">
            <a href="{{ route('menu') }}" @class(['px-2 py-1', 'font-semibold text-brand' => request()->routeIs('menu'), 'text-muted hover:text-ink' => ! request()->routeIs('menu')])>Menu</a>
            <a href="{{ route('home') }}#kunjungi" class="hidden px-2 py-1 text-muted hover:text-ink sm:inline">Lokasi & jam</a>
            @auth
                @unless (auth()->user()->isAdmin())
                    <a href="{{ route('cart') }}" class="relative px-2 py-1 text-muted hover:text-ink" aria-label="Keranjang">
                        <x-icon name="cart" />@if ($cartCount)<span class="absolute -right-1 -top-1 grid size-4 place-items-center rounded-full bg-brand text-[10px] font-semibold text-white">{{ $cartCount }}</span>@endif
                    </a>
                    <a href="{{ route('reservations.create') }}" class="btn btn-primary btn-sm">Reservasi</a>
                @endunless
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-ghost btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-2 py-1 text-muted hover:text-ink">Masuk</a>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Reservasi meja</a>
            @endauth
        </nav>
    </div>
</header>
@if (session('ok') || session('error'))<div class="mx-auto max-w-[1180px] px-6 pt-6 [&>div]:mb-0"><x-flash /></div>@endif
{{ $slot }}
<footer class="bg-ink text-paper/60">
    <div class="mx-auto flex max-w-[1180px] flex-wrap justify-between gap-3 px-6 py-8 text-xs">
        <p><span class="font-display text-sm italic text-paper">Dapur Lada</span> adalah restoran fiktif · DineFlow, proyek portofolio Laravel oleh Rizkan Aziz</p>
        <p>Foto: Unsplash</p>
    </div>
</footer>
</body>
</html>
