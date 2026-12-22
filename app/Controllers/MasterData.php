<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\PenulisModel;
use App\Models\PenerbitModel;
use App\Models\PelangganModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MasterData extends BaseController
{
    private array $resources = [
        'kategori' => [
            'title' => 'Kategori',
            'model' => KategoriModel::class,
            'fields' => [
                ['name' => 'nama_kategori', 'label' => 'Nama Kategori', 'required' => true],
                ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
            ],
        ],
        'penulis' => [
            'title' => 'Penulis',
            'model' => PenulisModel::class,
            'fields' => [
                ['name' => 'nama_penulis', 'label' => 'Nama Penulis', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                ['name' => 'biografi', 'label' => 'Biografi', 'type' => 'textarea'],
            ],
        ],
        'penerbit' => [
            'title' => 'Penerbit',
            'model' => PenerbitModel::class,
            'fields' => [
                ['name' => 'nama_penerbit', 'label' => 'Nama Penerbit', 'required' => true],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
                ['name' => 'telepon', 'label' => 'Telepon'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ],
        ],
        'pelanggan' => [
            'title' => 'Pelanggan',
            'model' => PelangganModel::class,
            'fields' => [
                ['name' => 'nama_pelanggan', 'label' => 'Nama Pelanggan', 'required' => true],
                [
                    'name' => 'jenis_kelamin',
                    'label' => 'Jenis Kelamin',
                    'type' => 'select',
                    'options' => [
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ],
                ],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
                ['name' => 'telepon', 'label' => 'Telepon'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
            ],
        ],
        'users' => [
            'title' => 'Pengguna',
            'model' => UserModel::class,
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama', 'required' => true],
                ['name' => 'username', 'label' => 'Username', 'required' => true],
                [
                    'name' => 'password',
                    'label' => 'Password',
                    'type' => 'password',
                    'required' => true,
                    'showInList' => false,
                ],
                [
                    'name' => 'role',
                    'label' => 'Role',
                    'type' => 'select',
                    'options' => [
                        'admin' => 'Admin',
                        'petugas' => 'Petugas',
                    ],
                    'required' => true,
                ],
            ],
        ],
    ];

    private function getResource(string $resource): array
    {
        if (!isset($this->resources[$resource])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->resources[$resource];
    }

    private function getModel(string $resource)
    {
        $config = $this->getResource($resource);
        $class = $config['model'];

        return new $class();
    }

    public function index(string $resource)
    {
        $config = $this->getResource($resource);

        $rows = $this->getModel($resource)
            ->orderBy('id', 'DESC')
            ->findAll();

        $listFields = array_values(array_filter(
            $config['fields'],
            static fn ($field) => ($field['showInList'] ?? true) === true
        ));

        return view('master/index', [
            'title' => 'Data ' . $config['title'],
            'resource' => $resource,
            'config' => $config,
            'fields' => $listFields,
            'rows' => $rows,
        ]);
    }

    public function create(string $resource)
    {
        $config = $this->getResource($resource);

        return view('master/form', [
            'title' => 'Tambah ' . $config['title'],
            'resource' => $resource,
            'config' => $config,
            'item' => [],
            'isEdit' => false,
        ]);
    }

    public function store(string $resource)
    {
        $config = $this->getResource($resource);
        $data = $this->collectData($config, false);

        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }

        try {
            $this->getModel($resource)->insert($data);

            return redirect()->to('/' . $resource)
                ->with('success', $config['title'] . ' berhasil ditambahkan.');
        } catch (\Throwable $e) {
            log_message('error', 'Simpan ' . $resource . ': ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Data gagal disimpan. Periksa kemungkinan data duplikat atau input yang tidak valid.');
        }
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->getResource($resource);
        $item = $this->getModel($resource)->find($id);

        if (!$item) {
            throw PageNotFoundException::forPageNotFound();
        }

        unset($item['password']);

        return view('master/form', [
            'title' => 'Ubah ' . $config['title'],
            'resource' => $resource,
            'config' => $config,
            'item' => $item,
            'isEdit' => true,
        ]);
    }

    public function update(string $resource, int $id)
    {
        $config = $this->getResource($resource);
        $model = $this->getModel($resource);

        if (!$model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = $this->collectData($config, true);

        if (isset($data['error'])) {
            return redirect()->back()->withInput()->with('error', $data['error']);
        }

        try {
            $model->update($id, $data);

            return redirect()->to('/' . $resource)
                ->with('success', $config['title'] . ' berhasil diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Ubah ' . $resource . ': ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Data gagal diperbarui. Periksa kemungkinan data duplikat atau input yang tidak valid.');
        }
    }

    public function delete(string $resource, int $id)
    {
        $config = $this->getResource($resource);

        try {
            $this->getModel($resource)->delete($id);

            return redirect()->to('/' . $resource)
                ->with('success', $config['title'] . ' berhasil dipindahkan ke tempat sampah.');
        } catch (\Throwable $e) {
            log_message('error', 'Hapus ' . $resource . ': ' . $e->getMessage());

            return redirect()->to('/' . $resource)
                ->with('error', 'Data tidak dapat dihapus.');
        }
    }

    public function trash(string $resource)
    {
        $config = $this->getResource($resource);

        $rows = $this->getModel($resource)
            ->onlyDeleted()
            ->orderBy('id', 'DESC')
            ->findAll();

        $listFields = array_values(array_filter(
            $config['fields'],
            static fn ($field) => ($field['showInList'] ?? true) === true
        ));

        return view('master/trash', [
            'title' => 'Tempat Sampah ' . $config['title'],
            'resource' => $resource,
            'config' => $config,
            'fields' => $listFields,
            'rows' => $rows,
        ]);
    }

    public function restore(string $resource, int $id)
    {
        $model = $this->getModel($resource);

        $item = $model->onlyDeleted()->find($id);

        if (!$item) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->update($id, ['deleted_at' => null]);

        return redirect()->to('/' . $resource . '/trash')
            ->with('success', 'Data berhasil dipulihkan.');
    }

    public function deletePermanent(string $resource, int $id)
    {
        $model = $this->getModel($resource);

        $item = $model->onlyDeleted()->find($id);

        if (!$item) {
            throw PageNotFoundException::forPageNotFound();
        }

        try {
            $model->delete($id, true);

            return redirect()->to('/' . $resource . '/trash')
                ->with('success', 'Data berhasil dihapus permanen.');
        } catch (\Throwable $e) {
            log_message('error', 'Hapus permanen ' . $resource . ': ' . $e->getMessage());

            return redirect()->to('/' . $resource . '/trash')
                ->with('error', 'Data tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
    }

    private function collectData(array $config, bool $isEdit): array
    {
        $data = [];

        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            $value = trim((string) $this->request->getPost($name));

            if (($field['type'] ?? '') === 'password') {
                if ($value === '' && $isEdit) {
                    continue;
                }

                if ($value === '') {
                    return ['error' => 'Password wajib diisi untuk pengguna baru.'];
                }

                $data[$name] = password_hash($value, PASSWORD_DEFAULT);
                continue;
            }

            if (($field['required'] ?? false) && $value === '') {
                return ['error' => $field['label'] . ' wajib diisi.'];
            }

            if (
                isset($field['options'])
                && $value !== ''
                && !array_key_exists($value, $field['options'])
            ) {
                return ['error' => 'Pilihan ' . $field['label'] . ' tidak valid.'];
            }

            $data[$name] = $value === '' ? null : $value;
        }

        return $data;
    }
}
