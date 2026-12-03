<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Court;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // ---------- Pengguna ----------
        User::create(['name' => 'Administrator SportBook', 'email' => 'admin@sportbook.test', 'phone' => '081200000001', 'password' => 'password', 'role' => 'admin']);

        $owners = collect([
            ['Budi Santoso', 'owner@sportbook.test', '081200000002'],
            ['Siti Rahmawati', 'owner2@sportbook.test', '081200000003'],
            ['Andre Wijaya', 'owner3@sportbook.test', '081200000004'],
        ])->map(fn ($o) => User::create(['name' => $o[0], 'email' => $o[1], 'phone' => $o[2], 'password' => 'password', 'role' => 'owner']));

        $customers = collect([
            ['Rina Pratama', 'customer@sportbook.test', '081300000001'],
            ['Dimas Aditya', 'dimas@sportbook.test', '081300000002'],
            ['Nadia Putri', 'nadia@sportbook.test', '081300000003'],
            ['Fajar Nugroho', 'fajar@sportbook.test', '081300000004'],
        ])->map(fn ($c) => User::create(['name' => $c[0], 'email' => $c[1], 'phone' => $c[2], 'password' => 'password', 'role' => 'customer']));

        // ---------- Kategori ----------
        $cats = [];
        foreach ([
            ['Badminton', 'badminton'], ['Futsal', 'futsal'], ['Basketball', 'basketball'],
            ['Tenis', 'tenis'], ['Voli', 'voli'], ['Tenis Meja', 'tenis-meja'],
        ] as [$name, $icon]) {
            $cats[$name] = Category::create(['name' => $name, 'slug' => Str::slug($name), 'icon' => $icon]);
        }

        // ---------- Venue & Lapangan ----------
        $data = [
            [0, 'Gor Victory Sport Center', 'Jakarta Selatan', 'Jl. Fatmawati Raya No. 21, Cilandak', 'Hall badminton indoor dengan lantai vinyl standar BWF, pencahayaan anti silau, dan ruang tunggu nyaman.', 'Parkir, Kantin, Toilet, Mushola, Wi-Fi', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80', 8, 23, [['Badminton', 'Lapangan A', 80000], ['Badminton', 'Lapangan B', 80000], ['Badminton', 'Lapangan C', 90000]]],
            [1, 'Futsal Arena Plus', 'Tangerang', 'Jl. BSD Raya Barat No. 8, Serpong', 'Lapangan futsal rumput sintetis premium dengan tribun mini dan ruang ganti ber-AC.', 'Parkir, Kantin, Ruang Ganti, Toilet, Shower', 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=900&q=80', 9, 24, [['Futsal', 'Lapangan 1', 100000], ['Futsal', 'Lapangan 2', 120000]]],
            [2, 'Basketball Zone', 'Jakarta Timur', 'Jl. Raya Bekasi KM 18, Cakung', 'Court basket indoor berlantai kayu parket lengkap dengan scoreboard digital.', 'Parkir, Toilet, Shower, Kantin, Loker', 'https://images.unsplash.com/photo-1504450758481-7338eba7524a?auto=format&fit=crop&w=900&q=80', 8, 22, [['Basketball', 'Court Utama', 120000], ['Basketball', 'Court Latihan', 90000]]],
            [0, 'Smash Point Badminton Hall', 'Jakarta Timur', 'Jl. Pondok Bambu Raya No. 5, Duren Sawit', 'Enam lapangan badminton dengan sirkulasi udara terbaik dan toko perlengkapan di lokasi.', 'Parkir, Pro Shop, Toilet, Mushola', 'https://cdn.phototourl.com/anon/2026-12-02-59678e35-9c3f-4a3c-8b73-bae38486e1d5.png', 7, 23, [['Badminton', 'Court 1', 75000], ['Badminton', 'Court 2', 75000], ['Badminton', 'Court 3', 75000]]],
            [1, 'GreenCourt Tennis Club', 'Jakarta Selatan', 'Jl. Senopati No. 40, Kebayoran Baru', 'Klub tenis dengan court hard surface bersertifikat, lampu malam, dan pelatih profesional.', 'Parkir, Pelatih, Kantin, Toilet, Shower', 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=900&q=80', 6, 22, [['Tenis', 'Court Hard 1', 150000], ['Tenis', 'Court Hard 2', 150000]]],
            [2, 'Ace Indoor Volley Arena', 'Bandung', 'Jl. Soekarno Hatta No. 301, Buahbatu', 'Arena voli indoor dengan net standar nasional dan lantai peredam benturan.', 'Parkir, Kantin, Toilet, Mushola, Ruang Ganti', 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=900&q=80', 8, 22, [['Voli', 'Arena Voli A', 110000], ['Voli', 'Arena Voli B', 110000]]],
            [1, 'Pingpong Corner', 'Bandung', 'Jl. Dago No. 112, Coblong', 'Ruang tenis meja ber-AC dengan meja standar turnamen dan area santai.', 'Parkir, Wi-Fi, Kafe, Toilet', null, 10, 22, [['Tenis Meja', 'Meja 1', 40000], ['Tenis Meja', 'Meja 2', 40000], ['Tenis Meja', 'Meja 3', 45000]]],
        ];

        $venues = collect();
        foreach ($data as [$ownerIdx, $name, $city, $address, $desc, $fac, $img, $open, $close, $courts]) {
            $venue = Venue::create([
                'owner_id' => $owners[$ownerIdx]->id,
                'name' => $name, 'slug' => Venue::uniqueSlug($name),
                'city' => $city, 'address' => $address, 'description' => $desc, 'facilities' => $fac,
                'phone' => $owners[$ownerIdx]->phone, 'image' => $img,
                'open_hour' => $open, 'close_hour' => $close, 'status' => 'active',
            ]);
            foreach ($courts as [$cat, $cname, $price]) {
                Court::create(['venue_id' => $venue->id, 'category_id' => $cats[$cat]->id, 'name' => $cname, 'price_per_hour' => $price]);
            }
            $venues->push($venue);
        }

        // Venue menunggu persetujuan admin (contoh alur moderasi)
        $pending = Venue::create([
            'owner_id' => $owners[2]->id, 'name' => 'Arena Mini Soccer Kemang', 'slug' => Venue::uniqueSlug('Arena Mini Soccer Kemang'),
            'city' => 'Jakarta Selatan', 'address' => 'Jl. Kemang Selatan No. 15', 'description' => 'Lapangan mini soccer baru.',
            'facilities' => 'Parkir, Toilet', 'phone' => $owners[2]->phone, 'open_hour' => 9, 'close_hour' => 23, 'status' => 'pending',
        ]);
        Court::create(['venue_id' => $pending->id, 'category_id' => $cats['Futsal']->id, 'name' => 'Lapangan Utama', 'price_per_hour' => 200000]);

        // ---------- Riwayat booking 45 hari ke belakang & beberapa ke depan ----------
        mt_srand(2026);
        $courtIds = Court::whereIn('venue_id', $venues->pluck('id'))->get();
        $methods = array_keys(Payment::METHODS);
        $comments = ['Lapangan bersih dan nyaman!', 'Pelayanan ramah, pasti balik lagi.', 'Lantai bagus, lampu terang.', 'Harga sesuai kualitas.', 'Booking mudah dan cepat.'];

        for ($i = 0; $i < 90; $i++) {
            $court = $courtIds[mt_rand(0, $courtIds->count() - 1)];
            $venue = $venues->firstWhere('id', $court->venue_id);
            $dayOffset = mt_rand(-45, 7);
            $date = now()->addDays($dayOffset)->toDateString();
            $start = mt_rand($venue->open_hour, $venue->close_hour - 2);
            $dur = mt_rand(1, 2);
            $end = min($start + $dur, $venue->close_hour);
            if (! $court->isFree($date, $start, $end)) {
                continue;
            }

            $past = $dayOffset < 0;
            $roll = mt_rand(1, 100);
            $status = $past ? ($roll <= 85 ? 'completed' : 'cancelled') : ($roll <= 70 ? 'confirmed' : 'pending');
            $total = $court->price_per_hour * ($end - $start);

            $booking = Booking::create([
                'code' => Booking::generateCode(),
                'user_id' => $customers[mt_rand(0, $customers->count() - 1)]->id,
                'court_id' => $court->id, 'play_date' => $date,
                'start_hour' => $start, 'end_hour' => $end,
                'total_price' => $total, 'status' => $status,
            ]);
            $booking->created_at = now()->addDays($dayOffset - 1);
            $booking->save();

            $paid = in_array($status, ['confirmed', 'completed'], true);
            Payment::create([
                'booking_id' => $booking->id, 'method' => $methods[mt_rand(0, count($methods) - 1)], 'amount' => $total,
                'status' => $paid ? 'paid' : ($status === 'cancelled' ? 'refunded' : 'unpaid'),
                'reference' => $paid ? 'PAY-'.Str::upper(Str::random(8)) : null,
                'paid_at' => $paid ? now()->addDays($dayOffset - 1) : null,
            ]);

            if ($status === 'completed' && mt_rand(1, 100) <= 70) {
                Review::create([
                    'user_id' => $booking->user_id, 'venue_id' => $venue->id, 'booking_id' => $booking->id,
                    'rating' => mt_rand(4, 5), 'comment' => $comments[mt_rand(0, count($comments) - 1)],
                ]);
            }
        }
    }
}
