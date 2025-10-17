<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class UsersController extends BaseController
{
    use ResponseTrait;
    
    protected $userModel;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->validation = \Config\Services::validation();
        
        helper(['form', 'text']);
        
        // Ensure user is admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
    }

    public function index()
    {
        $role = $this->request->getGet('role') ?? 'all';
        $search = $this->request->getGet('search');
        $perPage = $this->request->getGet('per_page') ?? 10;
        
        $data = [
            'title' => 'Manage Users',
            'role' => $role,
            'search' => $search,
            'perPage' => $perPage,
        ];
        
        // Get users based on filters
        $result = $this->userModel->getUsers(
            $role !== 'all' ? $role : null,
            $search,
            $perPage,
            $this->request->getGet('page') ?? 1
        );
        
        $data = array_merge($data, $result);
        
        return view('admin/users/index', $data);
    }

    public function pending()
    {
        $data = [
            'title' => 'Pending Approvals',
        ];
        
        // Get pending users
        $result = $this->userModel->getUsers(
            'pending',
            null,
            $this->request->getGet('per_page') ?? 10,
            $this->request->getGet('page') ?? 1
        );
        
        $data = array_merge($data, $result);
        
        return view('admin/users/pending', $data);
    }

    public function approve($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'User not found']);
        }
        
        // Generate a random password
        $password = random_string('alnum', 12);
        
        // Approve the user
        if ($this->userModel->approveUser($id, session()->get('user_id'), $password)) {
            // TODO: Send email with credentials
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User approved successfully',
                'password' => $password // In production, don't return the password, just send it via email
            ]);
        }
        
        return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to approve user']);
    }

    public function setPassword($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }
        
        $data = [
            'title' => 'Set Password',
            'user' => $user
        ];
        
        if ($this->request->getMethod() === 'post') {
            $rules = [
                'password' => 'required|min_length[6]|matches[password_confirm]',
                'password_confirm' => 'required|matches[password]',
            ];
            
            if ($this->validate($rules)) {
                $password = $this->request->getPost('password');
                
                if ($this->userModel->setPassword($id, $password)) {
                    return redirect()->to('/admin/users')->with('success', 'Password updated successfully');
                } else {
                    return redirect()->back()->with('error', 'Failed to update password');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }
        
        return view('admin/users/set_password', $data);
    }

    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'User not found']);
        }
        
        // Don't allow deleting self
        if ($user['id'] === session()->get('user_id')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'You cannot delete your own account']);
        }
        
        if ($this->userModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        }
        
        return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to delete user']);
    }

    public function bulkDelete()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $userIds = $this->request->getPost('user_ids');
        
        if (empty($userIds) || !is_array($userIds)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'No users selected']);
        }
        
        // Remove current user from the list to prevent self-deletion
        $userIds = array_diff($userIds, [session()->get('user_id')]);
        
        if (empty($userIds)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'No valid users selected']);
        }
        
        $deleted = 0;
        
        foreach ($userIds as $id) {
            if ($this->userModel->delete($id)) {
                $deleted++;
            }
        }
        
        return $this->response->setJSON([
            'success' => true,
            'message' => "Successfully deleted $deleted users"
        ]);
    }
}
