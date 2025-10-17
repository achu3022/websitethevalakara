<?php

namespace App\Models;

use CodeIgniter\Model;

class NoticeModel extends Model
{
    protected $table = 'notices';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'title', 'message', 'created_by', 'target_branch',
        'target_sub_branch', 'target_role'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getNoticesForUser($userId, $userRole, $userBranch, $userSubBranch, $limit = 10)
    {
        $builder = $this->builder();
        
        $builder->groupStart()
               ->where('target_role', 'all')
               ->orWhere('target_role', $userRole)
               ->orGroupStart()
                   ->where('target_branch', $userBranch)
                   ->groupStart()
                       ->where('target_sub_branch', null)
                       ->orWhere('target_sub_branch', $userSubBranch)
                   ->groupEnd()
               ->groupEnd()
               ->orWhere('created_by', $userId)
               ->groupEnd()
               ->orderBy('created_at', 'DESC')
               ->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    public function getNoticesWithFilters($filters = [], $perPage = 10, $page = 1)
    {
        $builder = $this->builder();
        
        if (!empty($filters['search'])) {
            $builder->groupStart()
                   ->like('title', $filters['search'])
                   ->orLike('message', $filters['search'])
                   ->groupEnd();
        }
        
        if (!empty($filters['target_role']) && $filters['target_role'] !== 'all') {
            $builder->where('target_role', $filters['target_role']);
        }
        
        if (!empty($filters['target_branch'])) {
            $builder->where('target_branch', $filters['target_branch']);
        }
        
        return [
            'notices' => $builder->orderBy('created_at', 'DESC')
                               ->paginate($perPage, 'default', $page),
            'pager' => $this->pager
        ];
    }

    public function getNoticeById($id)
    {
        return $this->find($id);
    }

    public function deleteNotice($id)
    {
        return $this->delete($id);
    }

    public function getNoticesCount()
    {
        return $this->countAllResults();
    }
}
