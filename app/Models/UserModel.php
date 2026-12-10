<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $tableFile          = 'users';
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama', 'email', 'password', 'role'];
    protected $useTimestamps    = true;
}