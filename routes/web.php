<?php

use Illuminate\Support\Facades\Route;

function formatRupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

$namaRestoran = 'Nasi Uduk Abang Ganteng';

    $menuMakanan = [
    ['nama' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan Utama', 'harga' => 18000, 'tersedia' => true],
    ['nama' => 'Ayam Goreng',         'kategori' => 'Makanan Utama', 'harga' => 20000, 'tersedia' => false],
    ['nama' => 'Mie Goreng',          'kategori' => 'Makanan Utama', 'harga' => 14000, 'tersedia' => true],
    ['nama' => 'Es Jeruk',            'kategori' => 'Minuman',       'harga' => 10000, 'tersedia' => true],
    ['nama' => 'Es Teh Manis',        'kategori' => 'Minuman',       'harga' => 8000,  'tersedia' => true],
    ['nama' => 'Jus Alpukat',         'kategori' => 'Minuman',       'harga' => 12000, 'tersedia' => false],
    ['nama' => 'Bakwan Jagung',         'kategori' => 'Cemilan',      'harga' => 5000,  'tersedia' => true],
];

Route::get('/', function () use ($namaRestoran, $menuMakanan) {
    return view('menu', [
        'namaRestoran' => $namaRestoran,
        'menus'        => $menuMakanan,
    ]);
});

Route::get('/pesan', function () use ($namaRestoran) {
    return view('pesan', [
        'namaRestoran' => $namaRestoran,
    ]);
});

Route::post('/pesan', function () {
    return 'Pesanan kamu sudah kami terima. Terima kasih!';
});
use App\Http\Controllers\MenuController;

Route::resource('menus', MenuController::class);

