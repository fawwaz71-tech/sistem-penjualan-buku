<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'username', 'password', 'role'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    
   /* protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at'; */
}
