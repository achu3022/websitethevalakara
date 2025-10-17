<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ContactsController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        
        // Ensure user is logged in and approved
        if (!session()->get('user_id') || session()->get('role') !== 'normal') {
            return redirect()->to('/login')->with('error', 'Please login with an approved account');
        }
    }

    public function index()
    {
        $filters = [
            'branch' => $this->request->getGet('branch'),
            'sub_branch' => $this->request->getGet('sub_branch'),
            'search' => $this->request->getGet('search'),
        ];
        
        $perPage = $this->request->getGet('per_page') ?? 10;
        
        // Get approved users with filters and pagination
        $result = $this->userModel->getApprovedUsers(
            $filters,
            $perPage,
            $this->request->getGet('page') ?? 1
        );
        
        $data = [
            'title' => 'Directory',
            'search' => $filters['search'],
            'selectedBranch' => $filters['branch'],
            'selectedSubBranch' => $filters['sub_branch'],
            'perPage' => $perPage,
            'branches' => $this->userModel->getBranches(),
            'subBranches' => $this->userModel->getSubBranches(),
        ];
        
        $data = array_merge($data, $result);
        
        return view('user/contacts/index', $data);
    }
    
    public function view($id = null)
    {
        $user = $this->userModel->where('id', $id)
                               ->where('role', 'normal')
                               ->first();
        
        if (!$user) {
            return redirect()->to('/contacts')->with('error', 'Contact not found');
        }
        
        $data = [
            'title' => 'View Contact',
            'contact' => $user
        ];
        
        return view('user/contacts/view', $data);
    }
}
