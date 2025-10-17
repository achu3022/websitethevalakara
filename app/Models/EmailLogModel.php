<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailLogModel extends Model
{
    protected $table = 'email_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'subject', 'body', 'filters', 'recipients_count', 'created_by'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function logEmail($subject, $body, $filters, $recipientsCount, $createdBy)
    {
        return $this->insert([
            'subject' => $subject,
            'body' => $body,
            'filters' => json_encode($filters),
            'recipients_count' => $recipientsCount,
            'created_by' => $createdBy
        ]);
    }

    public function getLogs($perPage = 10, $page = 1)
    {
        return [
            'logs' => $this->select('email_logs.*, users.email as created_by_email')
                          ->join('users', 'users.id = email_logs.created_by')
                          ->orderBy('created_at', 'DESC')
                          ->paginate($perPage, 'default', $page),
            'pager' => $this->pager
        ];
    }

    public function getLogsCount()
    {
        return $this->countAllResults();
    }

    public function deleteLog($id)
    {
        return $this->delete($id);
    }
}
