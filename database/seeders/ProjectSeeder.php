<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Fictional restaurant "Dapur Lada": menu, tables, guests, reservations and orders. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(21);

        $menu = [
            ['Ayam Bakar Taliwang', 'Sate & bakaran', 'Ayam kampung dibakar dengan bumbu cabai merah dan terasi khas Lombok, plus plecing kangkung.', 58000, '1584455486010-760bd0b28fc2', 'pedas,favorit', true],
            ['Ayam Goreng Kremes', 'Hidangan utama', 'Ayam ungkep bumbu kuning, digoreng renyah dengan kremesan, nasi, dan lalapan.', 45000, '1666239308347-4292ea2ff777', 'favorit', true],
            ['Ikan Bakar Sambal Dabu', 'Sate & bakaran', 'Ikan kakap bakar dengan sambal dabu-dabu tomat hijau dan kemangi.', 72000, '1613653739328-e86ebd77c9c8', 'pedas', true],
            ['Sate Kambing Muda', 'Sate & bakaran', '10 tusuk sate kambing muda, kecap manis, bawang merah, dan tomat.', 65000, '1529563021893-cc83c992d75d', '', true],
            ['Sate Ayam Madura', 'Sate & bakaran', '10 tusuk sate ayam dengan bumbu kacang, lontong, dan acar.', 42000, '1562607635-4608ff48a859', 'favorit', false],
            ['Asam Padeh Daging', 'Hidangan utama', 'Daging sapi dimasak kuah asam pedas khas Minang dengan asam kandis.', 62000, '1534939561126-855b8675edd7', 'pedas', false],
            ['Mi Goreng Jawa', 'Hidangan utama', 'Mi kuning dimasak arang dengan ayam suwir, kol, dan telur bebek.', 38000, '1680674814945-7945d913319c', '', false],
            ['Nasi Udang Telur', 'Hidangan utama', 'Nasi hangat, udang tumis saus tiram, telur orak-arik, dan acar.', 48000, '1564671165093-20688ff1fffa', '', false],
            ['Tahu Cabe Garam', 'Pendamping', 'Tahu sutra goreng dengan bawang putih, cabai rawit, dan daun bawang.', 28000, '1680169590313-9a14f3cd8148', 'vegetarian,pedas', false],
            ['Tumis Kangkung Terasi', 'Pendamping', 'Kangkung segar ditumis dengan terasi dan cabai.', 24000, null, 'pedas', false],
            ['Tempe Mendoan', 'Pendamping', 'Tempe tipis berbalut tepung bumbu, disajikan dengan sambal kecap.', 20000, null, 'vegetarian', false],
            ['Nasi Putih', 'Pendamping', 'Nasi pulen satu porsi.', 8000, null, 'vegetarian', false],
            ['Es Teh Serai', 'Minuman', 'Teh melati dingin dengan serai dan gula aren.', 15000, null, 'favorit', false],
            ['Es Jeruk Kunci', 'Minuman', 'Jeruk kunci peras dengan madu.', 18000, null, '', false],
            ['Wedang Jahe', 'Minuman', 'Jahe bakar, kayu manis, dan gula batu. Hangat.', 16000, null, 'vegetarian', false],
            ['Es Cendol Durian', 'Penutup', 'Cendol pandan, santan, gula aren, dan daging durian.', 32000, null, '', false],
            ['Klepon Gula Aren', 'Penutup', '6 butir klepon pandan dengan kelapa parut.', 22000, null, 'vegetarian', false],
        ];
        $items = collect($menu)->map(fn ($m) => MenuItem::create([
            'name' => $m[0], 'category' => $m[1], 'description' => $m[2], 'price' => $m[3], 'photo' => $m[4], 'tags' => $m[5], 'is_signature' => $m[6],
            'is_available' => $m[0] !== 'Es Cendol Durian',
        ]));

        foreach ([['Meja 1', 'Dalam', 2], ['Meja 2', 'Dalam', 2], ['Meja 3', 'Dalam', 4], ['Meja 4', 'Dalam', 4], ['Meja 5', 'Dalam', 6], ['Teras 1', 'Teras', 2], ['Teras 2', 'Teras', 4], ['Teras 3', 'Teras', 4], ['Lesehan', 'Saung', 8]] as [$n, $a, $c]) {
            DiningTable::create(['name' => $n, 'area' => $a, 'capacity' => $c]);
        }

        $names = ['Arif Budiman', 'Bella Safira', 'Candra Wijaya', 'Dinda Rahayu', 'Eko Santoso', 'Fitri Handayani', 'Gilang Ramadhan', 'Hesti Purnama',
            'Imam Syafii', 'Jessica Tanoto', 'Krisna Murti', 'Laras Ayu', 'Mega Puspita', 'Naufal Rizki'];
        $guests = collect($names)->map(fn ($n) => User::create(['name' => $n, 'email' => strtolower(str_replace(' ', '.', $n)).'@contoh.test', 'password' => 'password', 'role' => 'user']));
        $notes = [null, null, null, 'Ulang tahun, minta lilin', 'Perlu kursi bayi', 'Dekat jendela kalau bisa', null];

        // Reservations: past week (finished), today, next week (confirmed).
        for ($d = -6; $d <= 7; $d++) {
            $date = today()->addDays($d);
            foreach (Reservation::SLOTS as $time) {
                $evening = in_array($time, ['18:00', '19:00', '20:00']);
                $count = mt_rand($evening ? 2 : 0, $evening ? 6 : 2);
                for ($k = 0; $k < $count; $k++) {
                    $party = [2, 2, 2, 3, 4, 4, 5, 6][mt_rand(0, 7)];
                    $table = Reservation::findTable($date->toDateString(), $time, $party);
                    if (! $table) {
                        continue;
                    }
                    $start = $date->copy()->setTimeFromTimeString($time);
                    $status = $start->isFuture() ? 'confirmed' : ($start->gt(now()->subHours(2)) ? 'seated' : (mt_rand(1, 12) === 1 ? 'no_show' : 'completed'));
                    Reservation::create(['user_id' => $guests->random()->id, 'dining_table_id' => $table->id, 'date' => $date, 'time' => $time, 'party_size' => $party,
                        'note' => $notes[array_rand($notes)], 'status' => $status, 'created_at' => $start->copy()->subDays(mt_rand(1, 5))]);
                }
            }
        }

        // Orders: past week completed, today a mix.
        $orderable = $items->where('is_available', true)->values();
        for ($d = 6; $d >= 0; $d--) {
            $n = $d === 0 ? 14 : mt_rand(10, 18);
            for ($k = 0; $k < $n; $k++) {
                $at = today()->subDays($d)->setTime(mt_rand(11, 21), mt_rand(0, 59));
                if ($at->isFuture()) {
                    $at = now()->subMinutes(mt_rand(3, 300));
                }
                $mins = $at->diffInMinutes(now());
                $status = $d > 0 || $mins > 60 ? 'completed' : ($mins > 30 ? 'ready' : ($mins > 12 ? 'cooking' : 'received'));
                $this->order($guests->random(), $orderable, $at, $status);
            }
        }

        $demo = User::firstWhere('email', 'user@demo.test');
        Reservation::create(['user_id' => $demo->id, 'dining_table_id' => Reservation::findTable(today()->addDay()->toDateString(), '19:00', 4)->id, 'date' => today()->addDay(), 'time' => '19:00', 'party_size' => 4, 'note' => 'Ulang tahun ibu', 'status' => 'confirmed']);
        $this->order($demo, $orderable, today()->subDays(3)->setTime(12, 20), 'completed');
        $this->order($demo, $orderable, now()->subMinutes(15), 'cooking');
    }

    private function order(User $user, $menu, $at, string $status): void
    {
        $picked = $menu->random(mt_rand(2, 4));
        $subtotal = 0;
        $lines = $picked->map(function ($m) use (&$subtotal) {
            $qty = mt_rand(1, 3);
            $subtotal += $m->price * $qty;

            return ['menu_item_id' => $m->id, 'name' => $m->name, 'price' => $m->price, 'qty' => $qty];
        });
        $service = (int) round($subtotal * Order::SERVICE_RATE);
        $pickup = mt_rand(0, 1) === 1;
        $order = $user->orders()->create([
            'type' => $pickup ? 'pickup' : 'dine_in', 'pickup_time' => $pickup ? $at->copy()->addMinutes(30)->ceilMinutes(15)->format('H:i') : null,
            'subtotal' => $subtotal, 'service' => $service, 'total' => $subtotal + $service,
            'payment_method' => array_rand(Order::METHODS), 'status' => $status, 'note' => mt_rand(1, 5) === 1 ? 'Sambal dipisah' : null,
            'created_at' => $at, 'updated_at' => $status === 'completed' ? $at->copy()->addMinutes(40) : $at,
        ]);
        foreach ($lines as $l) {
            $order->items()->create($l);
        }
    }
}
