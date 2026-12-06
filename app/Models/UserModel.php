<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['role_id', 'name', 'email', 'password', 'phone', 'status'];
    protected $useSoftDeletes = true;

    public function getUserWithRole($email)
    {
        return $this->select('users.*, roles.role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->where('users.email', $email)
                    ->where('users.status', 'active')
                    ->first();
    }
}