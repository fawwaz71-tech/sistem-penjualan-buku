<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class SaleModel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_penjualan', 'tanggal_penjualan', 'pelanggan_id', 'user_id', 'total', 'status',
    ];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';

    public function getSalesWithRelations(): array
    {
        return $this->select('penjualan.*, pelanggan.nama_pelanggan, users.nama AS nama_petugas')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
            ->join('users', 'users.id = penjualan.user_id')
            ->orderBy('penjualan.id', 'DESC')
            ->findAll();
    }

    public function getSaleDetails(int $saleId): array
    {
        return $this->db->table('detail_penjualan')
            ->select('detail_penjualan.*, buku.kode_buku, buku.judul')
            ->join('buku', 'buku.id = detail_penjualan.buku_id')
            ->where('detail_penjualan.penjualan_id', $saleId)
            ->orderBy('detail_penjualan.id', 'ASC')
            ->get()->getResultArray();
    }

    public function createSale(int $customerId, int $userId, array $items): int
    {
        if ($items === []) {
            throw new RuntimeException('Minimal pilih satu buku untuk transaksi.');
        }

        // Gabungkan baris buku yang sama agar tidak melanggar UNIQUE(penjualan_id, buku_id).
        $quantities = [];
        foreach ($items as $item) {
            $bookId = (int) ($item['buku_id'] ?? 0);
            $qty = (int) ($item['jumlah'] ?? 0);
            if ($bookId <= 0 || $qty <= 0) {
                throw new RuntimeException('Buku dan jumlah harus diisi dengan benar.');
            }
            $quantities[$bookId] = ($quantities[$bookId] ?? 0) + $qty;
        }

        $db = $this->db;
        $db->transBegin();

        try {
            $code = 'PJ-' . date('Ymd-His') . '-' . random_int(100, 999);
            $db->table('penjualan')->insert([
                'kode_penjualan' => $code,
                'tanggal_penjualan' => date('Y-m-d H:i:s'),
                'pelanggan_id' => $customerId,
                'user_id' => $userId,
                'total' => 0,
                'status' => 'selesai',
            ]);
            $saleId = (int) $db->insertID();
            if ($saleId <= 0) {
                throw new RuntimeException('Transaksi tidak berhasil dibuat.');
            }

            $total = 0.0;
            foreach ($quantities as $bookId => $qty) {
                $book = $db->query('SELECT id, harga, stok FROM buku WHERE id = ? FOR UPDATE', [$bookId])->getRowArray();
                if (!$book) {
                    throw new RuntimeException('Salah satu buku tidak ditemukan.');
                }
                if ((int) $book['stok'] < $qty) {
                    throw new RuntimeException('Stok buku ID ' . $bookId . ' tidak mencukupi. Stok tersedia: ' . $book['stok']);
                }

                $unitPrice = (float) $book['harga'];
                $subtotal = $unitPrice * $qty;
                $total += $subtotal;

                $db->table('detail_penjualan')->insert([
                    'penjualan_id' => $saleId,
                    'buku_id' => $bookId,
                    'jumlah' => $qty,
                    'harga_satuan' => $unitPrice,
                ]);
                $db->table('buku')->where('id', $bookId)->update(['stok' => (int) $book['stok'] - $qty]);
            }

            $db->table('penjualan')->where('id', $saleId)->update(['total' => $total]);
            if ($db->transStatus() === false) {
                throw new RuntimeException('Database menolak penyimpanan transaksi.');
            }
            $db->transCommit();
            return $saleId;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function cancelSale(int $saleId): void
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $sale = $db->query('SELECT id, status FROM penjualan WHERE id = ? FOR UPDATE', [$saleId])->getRowArray();
            if (!$sale) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }
            if ($sale['status'] === 'batal') {
                throw new RuntimeException('Transaksi ini sudah dibatalkan sebelumnya.');
            }

            $details = $db->table('detail_penjualan')->where('penjualan_id', $saleId)->get()->getResultArray();
            foreach ($details as $detail) {
                $db->query('UPDATE buku SET stok = stok + ? WHERE id = ?', [(int) $detail['jumlah'], (int) $detail['buku_id']]);
            }

            $db->table('penjualan')->where('id', $saleId)->update(['status' => 'batal']);
            if ($db->transStatus() === false) {
                throw new RuntimeException('Pembatalan transaksi gagal disimpan.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
}
