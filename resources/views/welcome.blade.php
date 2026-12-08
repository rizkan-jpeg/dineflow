<x-layouts.public>
<main>
    <section class="mx-auto grid max-w-[1180px] gap-10 px-6 pt-12 pb-16 lg:grid-cols-[1fr_1.15fr] lg:items-center lg:pt-16">
        <div class="fade-up">
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-brand">Buka setiap hari · 11.00–22.00</p>
            <h1 class="mt-5 font-display text-[50px] font-medium leading-[1] tracking-[-0.02em] sm:text-[76px]">Sambal diulek, <em class="text-brand">meja</em> sudah menunggu.</h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-muted">Pesan meja untuk malam ini atau pesan makanan untuk diambil. Dapur kami memberi kabar saat pesananmu dimasak dan siap.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ auth()->check() ? route('reservations.create') : route('login') }}" class="btn btn-primary px-6 py-3">Reservasi meja</a>
                <a href="{{ route('menu') }}" class="btn btn-ghost px-6 py-3">Lihat menu & pesan</a>
            </div>
        </div>
        <div class="relative fade-up" style="animation-delay:.1s">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1100&h=820&q=78" alt="Ruang makan restoran dengan meja kayu dan lampu gantung" class="aspect-[11/8.2] w-full rounded-[10px] object-cover">
            <div class="absolute -bottom-6 left-6 rounded-[10px] bg-surface px-5 py-4 shadow-xl sm:-left-8">
                <p class="text-xs text-muted">Meja tersedia malam ini</p>
                <div class="mt-2 flex gap-1.5 font-medium">@foreach (['18.00', '19.00', '20.00'] as $t)<span class="rounded-md border border-line px-2.5 py-1 text-sm">{{ $t }}</span>@endforeach</div>
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-surface">
        <div class="mx-auto max-w-[1180px] px-6 py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="font-display text-4xl font-medium tracking-tight sm:text-5xl">Yang paling sering <em>dipesan</em></h2>
                <a href="{{ route('menu') }}" class="text-sm font-medium text-brand hover:underline">Menu lengkap →</a>
            </div>
            <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($signatures as $m)
                    <figure>
                        <img src="{{ $m->photoUrl(600, 680) }}" alt="{{ $m->name }}" class="aspect-[6/6.8] w-full rounded-[10px] object-cover" loading="lazy">
                        <figcaption class="mt-4 flex items-baseline justify-between gap-3"><span class="font-display text-xl">{{ $m->name }}</span><span class="text-sm text-muted">{{ rupiah($m->price) }}</span></figcaption>
                        <p class="mt-1 text-sm leading-relaxed text-muted">{{ $m->description }}</p>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kunjungi" class="mx-auto grid max-w-[1180px] gap-12 px-6 py-20 lg:grid-cols-[1.1fr_1fr] lg:items-center">
        <img src="https://images.unsplash.com/photo-1655740005902-2436216b82b8?auto=format&fit=crop&w=1000&h=720&q=75" alt="Bumbu dapur: bawang, cabai, dan rempah di atas meja kayu" class="aspect-[10/7.2] w-full rounded-[10px] object-cover">
        <div>
            <h2 class="font-display text-4xl font-medium tracking-tight">Cara kerjanya</h2>
            <ol class="mt-8 space-y-6">
                @foreach ([['Reservasi', 'Pilih tanggal, jam, dan jumlah orang. Sistem memilih meja terkecil yang muat, jadi meja besar tidak terbuang untuk berdua.'], ['Pesan', 'Masukkan menu ke keranjang, pilih ambil sendiri atau makan di tempat, lalu bayar (simulasi).'], ['Pantau', 'Status pesanan bergerak dari diterima, dimasak, sampai siap diambil.']] as [$t, $d])
                    <li class="grid grid-cols-[28px_1fr] gap-4"><span class="font-display text-2xl italic text-brand">{{ $loop->iteration }}</span><div><p class="font-semibold">{{ $t }}</p><p class="mt-1 leading-relaxed text-muted">{{ $d }}</p></div></li>
                @endforeach
            </ol>
            <dl class="mt-10 grid grid-cols-2 gap-6 border-t border-line pt-6 text-sm">
                <div><dt class="text-muted">Alamat (fiktif)</dt><dd class="mt-1 font-medium">Jl. Cempaka No. 12, Bandung</dd></div>
                <div><dt class="text-muted">Akun demo</dt><dd class="mt-1 font-medium">user@demo.test · password</dd></div>
            </dl>
        </div>
    </section>
</main>
</x-layouts.public>
