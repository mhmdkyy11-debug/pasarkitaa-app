<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], ['nama' => 'Administrator', 'password' => 'admin123', 'role' => 'admin']);
        User::updateOrCreate(['username' => 'demo'], ['nama' => 'Dina Maharani', 'password' => 'demo123', 'role' => 'user']);

        // nama => [harga, diskon, stok, terjual, rating, deskripsi]
        $katalog = [
            'Elektronik' => [
                'Earbuds Nirkabel Kalama X2' => [349000, 20, 42, 1280, 4.7, 'Earbuds Bluetooth 5.3 dengan peredam bising aktif. Baterai 7 jam per pengisian, total 28 jam dengan case. Tahan percikan air IPX4.'],
                'Power Bank 20.000 mAh Slim' => [289000, 0, 65, 2410, 4.8, 'Kapasitas 20.000 mAh dengan dua port USB-C dan satu USB-A. Mendukung pengisian cepat 22,5 W. Bodi aluminium, tebal 1,8 cm.'],
                'Keyboard Mekanik 75% Hot-swap' => [689000, 15, 18, 420, 4.6, 'Layout 75% dengan switch linear yang bisa dilepas pasang. Koneksi kabel, Bluetooth, dan 2,4 GHz. Keycap PBT double-shot.'],
                'Lampu Meja LED Dimmer' => [159000, 0, 90, 860, 4.5, 'Tiga warna cahaya dan lima tingkat kecerahan. Lengan lipat, pengisi daya nirkabel di dasar lampu.'],
            ],
            'Fashion' => [
                'Kemeja Linen Lengan Panjang' => [229000, 10, 55, 940, 4.6, 'Linen campuran katun, adem dipakai seharian. Tersedia ukuran S sampai XL, warna biru tua dan abu-abu muda.'],
                'Sneakers Kanvas Lowtop' => [399000, 25, 33, 1620, 4.7, 'Sol karet vulkanisir, bagian dalam berbantalan. Cocok untuk harian. Ukuran 38 sampai 44.'],
                'Tas Selempang Waterproof' => [185000, 0, 70, 1750, 4.5, 'Bahan nilon tebal anti air dengan resleting YKK. Muat ponsel, dompet, dan botol minum kecil.'],
                'Jaket Bomber Ringan' => [349000, 30, 24, 530, 4.4, 'Bomber tipis berlapis dalam jaring, nyaman untuk cuaca panas Jakarta di sore hari. Dua saku zip.'],
            ],
            'Rumah & Dapur' => [
                'Teko Listrik Stainless 1,7 L' => [199000, 12, 48, 1100, 4.7, 'Pemanas cepat, mati otomatis saat air mendidih. Bodi stainless food grade, tanpa BPA.'],
                'Set Pisau Dapur 5 Pcs' => [259000, 0, 37, 640, 4.8, 'Baja karbon tinggi dengan gagang kayu. Termasuk pisau chef, roti, santoku, serbaguna, dan kupas.'],
                'Rak Sepatu Bambu 4 Tingkat' => [175000, 0, 29, 380, 4.3, 'Rangka bambu laminasi, muat delapan pasang sepatu. Perakitan tanpa alat khusus.'],
                'Diffuser Aroma Ultrasonik' => [139000, 20, 60, 970, 4.5, 'Tangki 300 ml, lampu malam tiga warna. Mati otomatis saat air habis.'],
            ],
            'Makanan & Minuman' => [
                'Kopi Arabika Gayo 250 g' => [89000, 0, 120, 3200, 4.9, 'Biji sangrai medium dari dataran tinggi Gayo. Rasa cokelat dan karamel, asam lembut. Dikirim maksimal 3 hari setelah sangrai.'],
                'Madu Hutan Sumbawa 500 ml' => [115000, 10, 75, 1480, 4.8, 'Madu hutan murni tanpa campuran gula. Disaring sederhana, kemasan botol kaca.'],
                'Keripik Tempe Sagu 200 g' => [28000, 0, 200, 4100, 4.6, 'Tempe tipis berbalut tepung sagu, digoreng renyah dengan bumbu bawang. Tanpa pengawet.'],
                'Teh Hitam Daun Utuh 100 g' => [59000, 0, 85, 760, 4.7, 'Daun teh hitam utuh dari kebun Subang. Seduhan pekat dengan aroma bunga ringan.'],
            ],
            'Olahraga' => [
                'Matras Yoga TPE 6 mm' => [149000, 15, 52, 890, 4.6, 'Dua lapis TPE anti slip, bebas PVC. Dilengkapi tali pengikat. Ukuran 183 x 61 cm.'],
                'Botol Minum Termos 750 ml' => [129000, 0, 110, 2630, 4.8, 'Stainless dua dinding, menjaga dingin 24 jam dan panas 12 jam. Tutup anti bocor.'],
                'Resistance Band Set 5 Level' => [99000, 20, 80, 1340, 4.5, 'Lima tingkat tahanan dari 5 sampai 40 kg, berbahan lateks alami. Dilengkapi tas jinjing.'],
                'Sepatu Lari Ringan Rakit' => [549000, 18, 21, 310, 4.4, 'Bobot 240 g dengan midsole busa responsif. Bagian atas rajut elastis yang bernapas.'],
            ],
        ];

        foreach ($katalog as $namaKategori => $daftar) {
            $kat = Kategori::firstOrCreate(['slug' => Str::slug($namaKategori)], ['nama' => $namaKategori]);

            foreach ($daftar as $nama => [$harga, $diskon, $stok, $terjual, $rating, $deskripsi]) {
                if (Produk::where('nama', $nama)->exists()) {
                    continue;
                }
                Produk::create([
                    'kategori_id' => $kat->id,
                    'nama' => $nama,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'diskon' => $diskon,
                    'stok' => $stok,
                    'terjual' => $terjual,
                    'rating' => $rating,
                ]);
            }
        }
    }
}
