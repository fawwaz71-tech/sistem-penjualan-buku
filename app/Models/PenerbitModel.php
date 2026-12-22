<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerbitModel extends Model
{
    protected $table = 'penerbit';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_penerbit',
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
