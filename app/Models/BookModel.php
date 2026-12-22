<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_buku',
        'isbn',
        'judul',
        'kategori_id',
        'penulis_id',
        'penerbit_id',
        'tahun_terbit',
        'harga',
        'stok',
        'deskripsi',
        'deleted_at',
    ];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';

    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function getBooksWithRelations(): array
    {
        return $this->select('buku.*, kategori.nama_kategori, penulis.nama_penulis, penerbit.nama_penerbit')
            ->join('kategori', 'kategori.id = buku.kategori_id')
            ->join('penulis', 'penulis.id = buku.penulis_id')
            ->join('penerbit', 'penerbit.id = buku.penerbit_id')
            ->orderBy('buku.id', 'DESC')
            ->findAll();
    }

    public function getBookWithRelations(int $id): ?array
    {
        return $this->select('buku.*, kategori.nama_kategori, penulis.nama_penulis, penerbit.nama_penerbit')
            ->join('kategori', 'kategori.id = buku.kategori_id')
            ->join('penulis', 'penulis.id = buku.penulis_id')
            ->join('penerbit', 'penerbit.id = buku.penerbit_id')
            ->where('buku.id', $id)
            ->first();
    }
}
