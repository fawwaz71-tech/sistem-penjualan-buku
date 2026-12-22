<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $data = [
            'title' => 'Dashboard Penjualan Buku',
            'jumlahBuku' => $db->table('buku')->countAllResults(),
            'jumlahKategori' => $db->table('kategori')->countAllResults(),
            'jumlahPelanggan' => $db->table('pelanggan')->countAllResults(),
            'jumlahPenjualan' => $db->table('penjualan')->where('status', 'selesai')->countAllResults(),
            'totalPenjualan' => $db->table('penjualan')->selectSum('total')->where('status', 'selesai')->get()->getRowArray()['total'] ?? 0,
        ];

        return view('dashboard', $data);
    }
}
