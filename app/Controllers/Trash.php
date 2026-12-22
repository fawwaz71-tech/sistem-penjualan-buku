<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\KategoriModel;
use App\Models\PenulisModel;
use App\Models\PenerbitModel;
use App\Models\PelangganModel;

class Trash extends BaseController
{
    private array $resources = [
        'buku' => [
            'title' => 'Buku',
            'table' => 'buku',
            'model' => BookModel::class,
            'fields' => ['kode_buku', 'judul'],
        ],
        'kategori' => [
            'title' => 'Kategori',
            'table' => 'kategori',
            'model' => KategoriModel::class,
            'fields' => ['nama_kategori'],
        ],
        'penulis' => [
            'title' => 'Penulis',
            'table' => 'penulis',
            'model' => PenulisModel::class,
            'fields' => ['nama_penulis'],
        ],
        'penerbit' => [
            'title' => 'Penerbit',
            'table' => 'penerbit',
            'model' => PenerbitModel::class,
            'fields' => ['nama_penerbit'],
        ],
        'pelanggan' => [
            'title' => 'Pelanggan',
            'table' => 'pelanggan',
            'model' => PelangganModel::class,
            'fields' => ['nama_pelanggan'],
        ],
    ];

    // Menampilkan seluruh data dari lima kategori yang telah dihapus sementara.
    public function index()
    {
        $data['trash'] = [];

        foreach ($this->resources as $key => $config) {
            $model = new $config['model']();

            $data['trash'][$key] = [
                'title' => $config['title'],
                'fields' => $config['fields'],
                'rows' => $model->onlyDeleted()->findAll(),
            ];
        }

        return view('trash/index', $data);
    }

    public function restore(string $resource, int $id)
    {
        if (!isset($this->resources[$resource])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $table = $this->resources[$resource]['table'];

        $db = \Config\Database::connect();

        $db->query(
            "UPDATE {$table} SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL",
            [$id]
        );

        return redirect()->to('/trash')->with(
            'success',
            'Data berhasil dipulihkan.'
        );
    }

    public function deletePermanent(string $resource, int $id)
    {
        if (!isset($this->resources[$resource])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $table = $this->resources[$resource]['table'];

        try {
            $db = \Config\Database::connect();

            $db->query(
                "DELETE FROM {$table} WHERE id = ? AND deleted_at IS NOT NULL",
                [$id]
            );

            return redirect()->to('/trash')->with(
                'success',
                'Data berhasil dihapus permanen.'
            );
        } catch (\Throwable $e) {
            return redirect()->to('/trash')->with(
                'error',
                'Data tidak dapat dihapus permanen karena masih digunakan oleh data lain.'
            );
        }
    }
}
