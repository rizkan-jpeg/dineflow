<?php

return [
    'name' => env('APP_NAME', 'DineFlow'),
    'tagline' => 'Reservasi meja & pesan makanan',
    'logo' => 'Df',
    'fonts' => 'https://fonts.bunny.net/css?family=fraunces:400,500,600,700,400i,600i|outfit:400,500,600&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Meja sudah disiapkan. Tinggal datang dan pesan seperti biasa.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Dapur', 'admin.kitchen', 'list', 'admin.kitchen*'],
        ['Reservasi', 'admin.reservations.index', 'calendar', 'admin.reservations.*'],
        ['Menu', 'admin.menu.index', 'book', 'admin.menu.*'],
        ['Pengguna', 'admin.users.index', 'users', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Menu & pesan', 'menu', 'book', 'menu|cart'],
        ['Reservasi meja', 'reservations.index', 'calendar', 'reservations.*'],
        ['Pesanan saya', 'orders.index', 'cart', 'orders.*'],
    ],

    'demo_notice' => 'Proyek portofolio — restoran, menu, dan pembayaran adalah simulasi dengan data contoh.',
];
