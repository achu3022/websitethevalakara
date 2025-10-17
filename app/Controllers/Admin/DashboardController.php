<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\NoticeModel;
use App\Models\EmailLogModel;

class DashboardController extends BaseController
{
    protected $userModel;
    protected $noticeModel;
    protected $emailLogModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->noticeModel = new NoticeModel();
        $this->emailLogModel = new EmailLogModel();
        
        // Ensure user is admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Admin Dashboard',
            'pendingUsersCount' => $this->userModel->where('role', 'pending')->countAllResults(),
            'activeUsersCount' => $this->userModel->where('role', 'normal')->countAllResults(),
            'totalUsersCount' => $this->userModel->countAllResults(),
            'recentNotices' => $this->noticeModel->orderBy('created_at', 'DESC')
                                               ->findAll(5),
            'recentEmails' => $this->emailLogModel->orderBy('created_at', 'DESC')
                                                ->findAll(5),
        ];

        return view('admin/dashboard/index', $data);
    }
}
