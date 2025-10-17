<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\EmailLogModel;
use CodeIgniter\API\ResponseTrait;

class EmailController extends BaseController
{
    use ResponseTrait;
    
    protected $userModel;
    protected $emailLogModel;
    protected $email;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->emailLogModel = new EmailLogModel();
        $this->email = \Config\Services::email();
        $this->validation = \Config\Services::validation();
        
        helper(['form', 'text']);
        
        // Ensure user is admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
    }

    public function compose()
    {
        $data = [
            'title' => 'Compose Email',
            'branches' => $this->userModel->getBranches(),
            'subBranches' => $this->userModel->getSubBranches(),
        ];
        
        return view('admin/email/compose', $data);
    }

    public function send()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $rules = [
            'subject' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[10]',
            'target_role' => 'required|in_list[all,normal,pending,admin]',
            'target_branch' => 'permit_empty',
            'target_sub_branch' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'error' => 'Validation failed',
                'errors' => $this->validation->getErrors()
            ]);
        }
        
        $filters = [
            'role' => $this->request->getPost('target_role'),
            'branch' => $this->request->getPost('target_branch') ?: null,
            'sub_branch' => $this->request->getPost('target_sub_branch') ?: null,
        ];
        
        // Get recipients based on filters
        $recipients = $this->userModel->getUsersForEmail($filters);
        
        if (empty($recipients)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'No recipients found matching the criteria']);
        }
        
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');
        $recipientCount = count($recipients);
        
        // Log the email
        $emailLogId = $this->emailLogModel->logEmail(
            $subject,
            $message,
            $filters,
            $recipientCount,
            session()->get('user_id')
        );
        
        // Send emails in background (you might want to use a queue system in production)
        $this->sendEmailsInBackground($recipients, $subject, $message, $emailLogId);
        
        return $this->response->setJSON([
            'success' => true,
            'message' => "Email queued for sending to {$recipientCount} recipients",
            'log_id' => $emailLogId
        ]);
    }
    
    protected function sendEmailsInBackground($recipients, $subject, $message, $logId)
    {
        // In a production environment, you would use a proper queue system
        // This is a simplified example that runs in the background
        
        // Store email data in a temporary file (for demonstration)
        $emailData = [
            'recipients' => array_column($recipients, 'email'),
            'subject' => $subject,
            'message' => $message,
            'log_id' => $logId,
            'sent_at' => date('Y-m-d H:i:s')
        ];
        
        $tempFile = WRITEPATH . 'email_queue/' . uniqid('email_') . '.json';
        
        // Ensure directory exists
        if (!is_dir(dirname($tempFile))) {
            mkdir(dirname($tempFile), 0777, true);
        }
        
        file_put_contents($tempFile, json_encode($emailData));
        
        // In a real application, you would use a proper queue system
        // This is just a placeholder to demonstrate the concept
        // You would typically have a separate worker process that processes these files
        
        // For demo purposes, we'll simulate sending emails
        $this->simulateEmailSending($emailData);
        
        return true;
    }
    
    protected function simulateEmailSending($emailData)
    {
        // In a real application, this would send actual emails
        // For demo purposes, we'll just log the action
        log_message('info', 'Sending email: ' . json_encode([
            'subject' => $emailData['subject'],
            'recipient_count' => count($emailData['recipients']),
            'log_id' => $emailData['log_id']
        ]));
        
        // Email log is already created, no need to update status since we don't have that field
    }

    public function logs()
    {
        $perPage = $this->request->getGet('per_page') ?? 10;
        
        $data = [
            'title' => 'Email Logs',
            'perPage' => $perPage,
        ];
        
        // Get email logs with pagination
        $result = $this->emailLogModel->getLogs(
            $perPage,
            $this->request->getGet('page') ?? 1
        );
        
        $data = array_merge($data, $result);
        
        return view('admin/email/logs', $data);
    }
    
    public function previewRecipients()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $filters = [
            'role' => $this->request->getGet('target_role') ?? 'all',
            'branch' => $this->request->getGet('target_branch') ?: null,
            'sub_branch' => $this->request->getGet('target_sub_branch') ?: null,
        ];
        
        // Get recipient count based on filters
        $recipients = $this->userModel->getUsersForEmail($filters);
        $count = count($recipients);
        
        // Get a sample of recipients (first 5)
        $sample = array_slice($recipients, 0, 5);
        
        return $this->response->setJSON([
            'count' => $count,
            'sample' => $sample,
            'filters' => $filters
        ]);
    }
}
