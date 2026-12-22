<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerbitModel extends Model
{
    protected $table = 'penerbit';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_penerbit', 'alamat', 'telepon', 'email'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
