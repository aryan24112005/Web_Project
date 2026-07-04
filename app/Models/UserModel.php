<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'login_id',
        'username',
        'email',
        'mobile',
        'password',
        'role_id',
        'status',
        'is_verified',
        'last_login',
        'remember_token',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}