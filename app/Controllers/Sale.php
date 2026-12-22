<?php

namespace App\Controllers;

use App\Models\SaleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sale extends BaseController
{
    private function formOptions(): array
    {
        $db = db_connect();
        return [
            'customers' => $db->table('pelanggan')->orderBy('nama_pelanggan')->get()->getResultArray(),
            'users' => $db->table('users')->select('id, nama, username')->orderBy('nama')->get()->getResultArray(),
            'books' => $db->table('buku')->select('id, kode_buku, judul, harga, stok')->where('stok >', 0)->orderBy('judul')->get()->getResultArray(),
        ];
    }

    public function index()
    {
        return view('sales/index', [
            'title' => 'Data Penjualan',
            'sales' => (new SaleModel())->getSalesWithRelations(),
        ]);
    }

    public function create()
    {
        return view('sales/form', array_merge(['title' => 'Tambah Penjualan'], $this->formOptions()));
    }

    // Memproses data transaksi penjualan dan memastikan jumlah stok buku sesuai.
    public function store()
    {
        $customerId = (int) $this->request->getPost('pelanggan_id');
        $userId = (int) $this->request->getPost('user_id');
        if ($customerId <= 0 || $userId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Pelanggan dan petugas wajib dipilih.');
        }

        $bookIds = $this->request->getPost('buku_id') ?? [];
        $quantities = $this->request->getPost('jumlah') ?? [];
        $items = [];
        foreach ($bookIds as $index => $bookId) {
            $qty = (int) ($quantities[$index] ?? 0);
            if ((int) $bookId > 0 && $qty > 0) {
                $items[] = ['buku_id' => (int) $bookId, 'jumlah' => $qty];
            } elseif ((int) $bookId > 0 || $qty > 0) {
                return redirect()->back()->withInput()->with('error', 'Setiap baris buku harus memiliki buku dan jumlah yang benar.');
            }
        }

        try {
            $saleId = (new SaleModel())->createSale($customerId, $userId, $items);
            return redirect()->to('/penjualan/' . $saleId)->with('success', 'Transaksi penjualan berhasil disimpan dan stok buku telah diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Simpan penjualan: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $sale = db_connect()->table('penjualan')
            ->select('penjualan.*, pelanggan.nama_pelanggan, users.nama AS nama_petugas')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
            ->join('users', 'users.id = penjualan.user_id')
            ->where('penjualan.id', $id)->get()->getRowArray();
        if (!$sale) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('sales/show', [
            'title' => 'Detail Penjualan', 'sale' => $sale,
            'details' => (new SaleModel())->getSaleDetails($id),
        ]);
    }

    public function cancel(int $id)
    {
        try {
            (new SaleModel())->cancelSale($id);
            return redirect()->to('/penjualan/' . $id)->with('success', 'Transaksi dibatalkan dan stok buku telah dikembalikan.');
        } catch (\Throwable $e) {
            log_message('error', 'Batalkan penjualan: ' . $e->getMessage());
            return redirect()->to('/penjualan/' . $id)->with('error', $e->getMessage());
        }
    }
}
