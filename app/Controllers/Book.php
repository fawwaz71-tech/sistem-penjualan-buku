<?php

namespace App\Controllers;

use App\Models\BookModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Book extends BaseController
{
    private function formOptions(): array
    {
        $db = db_connect();
        return [
            'categories' => $db->table('kategori')->orderBy('nama_kategori')->get()->getResultArray(),
            'authors' => $db->table('penulis')->orderBy('nama_penulis')->get()->getResultArray(),
            'publishers' => $db->table('penerbit')->orderBy('nama_penerbit')->get()->getResultArray(),
        ];
    }

    public function index()
    {
        return view('books/index', [
            'title' => 'Data Buku',
            'books' => (new BookModel())->getBooksWithRelations(),
        ]);
    }

    public function create()
    {
        return view('books/form', array_merge([
            'title' => 'Tambah Buku', 'book' => [], 'isEdit' => false,
        ], $this->formOptions()));
    }

    public function store()
    {
        $data = $this->collectBookData();
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }
        try {
            (new BookModel())->insert($data);
            return redirect()->to('/buku')->with('success', 'Buku berhasil ditambahkan.');
        } catch (\Throwable $e) {
            log_message('error', 'Simpan buku: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Buku gagal disimpan. Periksa kode buku/ISBN dan pilihan relasinya.');
        }
    }

    public function show(int $id)
    {
        $book = (new BookModel())->getBookWithRelations($id);
        if (!$book) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('books/show', ['title' => 'Detail Buku', 'book' => $book]);
    }

    public function edit(int $id)
    {
        $book = (new BookModel())->find($id);
        if (!$book) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('books/form', array_merge([
            'title' => 'Ubah Buku', 'book' => $book, 'isEdit' => true,
        ], $this->formOptions()));
    }

    public function update(int $id)
    {
        if (!(new BookModel())->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $data = $this->collectBookData();
        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }
        try {
            (new BookModel())->update($id, $data);
            return redirect()->to('/buku')->with('success', 'Data buku berhasil diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Ubah buku: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Data buku gagal diperbarui. Periksa kode buku/ISBN dan pilihan relasinya.');
        }
    }

    public function delete(int $id)
    {
        try {
            (new BookModel())->delete($id);
            return redirect()->to('/buku')->with('success', 'Buku berhasil dihapus.');
        } catch (\Throwable $e) {
            log_message('error', 'Hapus buku: ' . $e->getMessage());
            return redirect()->to('/buku')->with('error', 'Buku tidak dapat dihapus karena sudah tercatat dalam transaksi penjualan.');
        }
    }

    private function collectBookData(): array
    {
        $required = ['kode_buku' => 'Kode Buku', 'judul' => 'Judul', 'kategori_id' => 'Kategori', 'penulis_id' => 'Penulis', 'penerbit_id' => 'Penerbit', 'harga' => 'Harga', 'stok' => 'Stok'];
        $data = [];
        foreach ($required as $name => $label) {
            if (trim((string) $this->request->getPost($name)) === '') {
                return ['error' => $label . ' wajib diisi.'];
            }
            $data[$name] = $this->request->getPost($name);
        }
        $data['isbn'] = trim((string) $this->request->getPost('isbn')) ?: null;
        $data['tahun_terbit'] = trim((string) $this->request->getPost('tahun_terbit')) ?: null;
        $data['deskripsi'] = trim((string) $this->request->getPost('deskripsi')) ?: null;
        if (!is_numeric($data['harga']) || (float) $data['harga'] < 0) {
            return ['error' => 'Harga harus berupa angka nol atau lebih.'];
        }
        if (filter_var($data['stok'], FILTER_VALIDATE_INT) === false || (int) $data['stok'] < 0) {
            return ['error' => 'Stok harus berupa bilangan bulat nol atau lebih.'];
        }
        $data['kategori_id'] = (int) $data['kategori_id'];
        $data['penulis_id'] = (int) $data['penulis_id'];
        $data['penerbit_id'] = (int) $data['penerbit_id'];
        $data['harga'] = (float) $data['harga'];
        $data['stok'] = (int) $data['stok'];
        if ($data['tahun_terbit'] !== null) {
            if (filter_var($data['tahun_terbit'], FILTER_VALIDATE_INT) === false) {
                return ['error' => 'Tahun terbit harus berupa angka.'];
            }
            $data['tahun_terbit'] = (int) $data['tahun_terbit'];
        }
        return $data;
    }
}
