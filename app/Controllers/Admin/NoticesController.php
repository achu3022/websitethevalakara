<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NoticeModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class NoticesController extends BaseController
{
    use ResponseTrait;
    
    protected $noticeModel;
    protected $userModel;
    protected $validation;

    public function __construct()
    {
        $this->noticeModel = new NoticeModel();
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
        $search = $this->request->getGet('search');
        $targetRole = $this->request->getGet('target_role') ?? 'all';
        $targetBranch = $this->request->getGet('target_branch');
        $perPage = $this->request->getGet('per_page') ?? 10;
        
        $filters = [
            'search' => $search,
            'target_role' => $targetRole,
            'target_branch' => $targetBranch
        ];
        
        $data = [
            'title' => 'Manage Notices',
            'search' => $search,
            'targetRole' => $targetRole,
            'targetBranch' => $targetBranch,
            'perPage' => $perPage,
            'branches' => $this->userModel->getBranches(),
        ];
        
        // Get notices with filters and pagination
        $result = $this->noticeModel->getNoticesWithFilters(
            $filters,
            $perPage,
            $this->request->getGet('page') ?? 1
        );
        
        $data = array_merge($data, $result);
        
        return view('admin/notices/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Notice',
            'validation' => $this->validation,
            'branches' => $this->userModel->getBranches(),
        ];
        
        return view('admin/notices/create', $data);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[10]',
            'target_role' => 'required|in_list[all,normal,pending,admin]',
            'target_branch' => 'permit_empty',
            'target_sub_branch' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        
        $data = [
            'title' => $this->request->getPost('title'),
            'message' => $this->request->getPost('message'),
            'created_by' => session()->get('user_id'),
            'target_role' => $this->request->getPost('target_role'),
            'target_branch' => $this->request->getPost('target_branch') ?: null,
            'target_sub_branch' => $this->request->getPost('target_sub_branch') ?: null,
        ];
        
        if ($this->noticeModel->save($data)) {
            return redirect()->to('/admin/notices')->with('success', 'Notice created successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to create notice');
        }
    }

    public function edit($id = null)
    {
        $notice = $this->noticeModel->find($id);
        
        if (!$notice) {
            return redirect()->to('/admin/notices')->with('error', 'Notice not found');
        }
        
        $data = [
            'title' => 'Edit Notice',
            'notice' => $notice,
            'validation' => $this->validation,
            'branches' => $this->userModel->getBranches(),
        ];
        
        return view('admin/notices/edit', $data);
    }

    public function update($id = null)
    {
        $notice = $this->noticeModel->find($id);
        
        if (!$notice) {
            return redirect()->to('/admin/notices')->with('error', 'Notice not found');
        }
        
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[10]',
            'target_role' => 'required|in_list[all,normal,pending,admin]',
            'target_branch' => 'permit_empty',
            'target_sub_branch' => 'permit_empty',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        
        $data = [
            'id' => $id,
            'title' => $this->request->getPost('title'),
            'message' => $this->request->getPost('message'),
            'target_role' => $this->request->getPost('target_role'),
            'target_branch' => $this->request->getPost('target_branch') ?: null,
            'target_sub_branch' => $this->request->getPost('target_sub_branch') ?: null,
        ];
        
        if ($this->noticeModel->save($data)) {
            return redirect()->to('/admin/notices')->with('success', 'Notice updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update notice');
        }
    }

    public function delete($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }
        
        $notice = $this->noticeModel->find($id);
        
        if (!$notice) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Notice not found']);
        }
        
        if ($this->noticeModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notice deleted successfully'
            ]);
        }
        
        return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to delete notice']);
    }
}
