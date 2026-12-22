<?php

namespace App\Models;

use CodeIgniter\Model;

class PenulisModel extends Model
{
    protected $table = 'penulis';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_penulis',
        'email',
        'biografi',
        'deleted_at'
    ];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
}
