<?php
// Tipe field: text, number, password, file, relasi [tabel, kolom], atau pilihan ['pilihan', ...]
$nama = fn($k, $l) => [$k => [$l, 'text']];
return [
  'produk' => ['judul' => 'Produk', 'field' => [
    'nama_produk' => ['Nama Produk', 'text'],
    'kategori_id' => ['Kategori', ['relasi', 'kategori', 'nama_kategori']],
    'brand_id' => ['Brand', ['relasi', 'brand', 'nama_brand']],
    'ukuran_id' => ['Ukuran', ['relasi', 'ukuran', 'nama_ukuran']],
    'warna_id' => ['Warna', ['relasi', 'warna', 'nama_warna']],
    'distributor_id' => ['Distributor', ['relasi', 'distributor', 'nama_distributor']],
    'toko_id' => ['Toko', ['relasi', 'toko', 'nama_toko']],
    'harga' => ['Harga', 'number'],
    'stok' => ['Stok', 'number'],
    'gambar' => ['Gambar Produk', 'file'],
  ]],
  'brand' => ['judul' => 'Brand', 'field' => $nama('nama_brand', 'Nama Brand')],
  'kategori' => ['judul' => 'Kategori', 'field' => $nama('nama_kategori', 'Nama Kategori')],
  'ukuran' => ['judul' => 'Ukuran', 'field' => $nama('nama_ukuran', 'Nama Ukuran')],
  'warna' => ['judul' => 'Warna', 'field' => $nama('nama_warna', 'Nama Warna')],
  'distributor' => ['judul' => 'Distributor', 'field' => [
    'nama_distributor' => ['Nama Distributor', 'text'],
    'telepon' => ['Telepon', 'text'],
    'alamat'  => ['Alamat', 'text'],
  ]],
  'toko' => ['judul' => 'Toko', 'field' => ['nama_toko' => ['Nama Toko', 'text'], 'alamat' => ['Alamat', 'text']]],
  'pesanan' => ['judul' => 'Pesanan', 'field' => [
    'nama_pembeli' => ['Nama Pembeli', 'text'],
    'produk_id'    => ['Produk', ['relasi', 'produk', 'nama_produk']],
    'jumlah'       => ['Jumlah', 'number'],
    'pembayaran'   => ['Pembayaran', ['pilihan', 'Transfer Bank', 'COD']],
    'status'       => ['Status', ['pilihan', 'Diproses', 'Dikirim', 'Selesai']],
  ]],
  'user' => ['judul' => 'User', 'field' => [
    'nama' => ['Nama', 'text'], 'username' => ['Username', 'text'], 'password' => ['Password', 'password'],
  ]],
];
