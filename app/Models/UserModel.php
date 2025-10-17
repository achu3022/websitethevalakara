<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'firstname', 'middlename', 'lastname', 'email', 'password',
        'whatsapp_number', 'contact_number', 'role', 'address',
        'branch', 'sub_branch', 'approved_by'
    ];
    protected $useTimestamps = false;
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function getUsers($role = null, $search = null, $perPage = 10, $page = 1)
    {
        if ($role) {
            $this->where('role', $role);
        }

        if ($search) {
            $this->groupStart()
                ->like('firstname', $search)
                ->orLike('lastname', $search)
                ->orLike('email', $search)
                ->orLike('whatsapp_number', $search)
                ->orLike('contact_number', $search)
                ->orLike('branch', $search)
                ->orLike('sub_branch', $search)
                ->groupEnd();
        }

        return [
            'users' => $this->orderBy('created_at', 'DESC')
                           ->paginate($perPage, 'default', $page),
            'pager' => $this->pager
        ];
    }

    public function getApprovedUsers($filters = [], $perPage = 10, $page = 1)
    {
        // Start with base query for approved users only
        $this->where('role', 'normal');

        if (!empty($filters['branch'])) {
            $this->where('branch', $filters['branch']);
        }

        if (!empty($filters['sub_branch'])) {
            $this->where('sub_branch', $filters['sub_branch']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $this->groupStart()
                 ->like('firstname', $search)
                 ->orLike('lastname', $search)
                 ->orLike('email', $search)
                 ->orLike('whatsapp_number', $search)
                 ->groupEnd();
        }

        return [
            'users' => $this->orderBy('firstname', 'ASC')
                           ->paginate($perPage, 'default', $page),
            'pager' => $this->pager
        ];
    }

    public function approveUser($userId, $approverId, $password = null)
    {
        $data = [
            'role' => 'normal',
            'approved_by' => $approverId
        ];
        
        if ($password) {
            $data['password'] = $password;
        }
        
        return $this->update($userId, $data);
    }

    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function getUserByPhone($phone)
    {
        return $this->where('whatsapp_number', $phone)
                   ->orWhere('contact_number', $phone)
                   ->first();
    }

    public function getUserByEmailOrPhone($emailOrPhone)
    {
        return $this->where('email', $emailOrPhone)
                   ->orWhere('whatsapp_number', $emailOrPhone)
                   ->orWhere('contact_number', $emailOrPhone)
                   ->first();
    }

    public function getUsersForEmail($filters = [])
    {
        $builder = $this->builder()
                       ->where('role !=', 'pending');
        
        if (!empty($filters['role']) && $filters['role'] !== 'all') {
            $builder->where('role', $filters['role']);
        }
        
        if (!empty($filters['branch'])) {
            $builder->where('branch', $filters['branch']);
        }
        
        if (!empty($filters['sub_branch'])) {
            $builder->where('sub_branch', $filters['sub_branch']);
        }
        
        return $builder->get()->getResultArray();
    }

    public function getPendingUsersCount()
    {
        return $this->where('role', 'pending')->countAllResults();
    }

    public function getUsersCount($role = null)
    {
        $builder = $this->builder();
        if ($role) {
            $builder->where('role', $role);
        }
        return $builder->countAllResults();
    }

    public function deleteUser($userId)
    {
        return $this->delete($userId);
    }

    public function setPassword($userId, $password)
    {
        return $this->update($userId, [
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ]);
    }

    public function getUsersByIds($userIds)
    {
        return $this->whereIn('id', $userIds)->findAll();
    }

    public function getBranches()
    {
        return $this->select('branch')
                   ->where('branch IS NOT NULL')
                   ->where('branch !=', '')
                   ->distinct()
                   ->orderBy('branch')
                   ->findAll();
    }

    public function getSubBranches()
    {
        return $this->select('sub_branch')
                   ->where('sub_branch IS NOT NULL')
                   ->where('sub_branch !=', '')
                   ->distinct()
                   ->orderBy('sub_branch')
                   ->findAll();
    }
}
