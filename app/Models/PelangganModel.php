<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_pelanggan',
        'jenis_kelamin',
        'alamat',
        'telepon',
        'email',
        'deleted_at'
    ];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
}
