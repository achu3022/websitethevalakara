<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\NoticeModel;

class DashboardController extends BaseController
{
    protected $noticeModel;

    public function __construct()
    {
        $this->noticeModel = new NoticeModel();
        
        // Ensure user is logged in and approved
        if (!session()->get('user_id') || session()->get('role') !== 'normal') {
            return redirect()->to('/login')->with('error', 'Please login with an approved account');
        }
    }

    public function index()
    {
        $user = [
            'id' => session()->get('user_id'),
            'name' => session()->get('name'),
            'email' => session()->get('email'),
            'role' => session()->get('role'),
            'branch' => session()->get('branch'),
            'sub_branch' => session()->get('sub_branch'),
        ];

        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'notices' => $this->noticeModel->getNoticesForUser(
                $user['id'],
                $user['role'],
                $user['branch'],
                $user['sub_branch'],
                5 // Limit to 5 most recent notices
            )
        ];

        return view('user/dashboard/index', $data);
    }

    public function profile()
    {
        $data = [
            'title' => 'My Profile',
            'user' => [
                'id' => session()->get('user_id'),
                'name' => session()->get('name'),
                'email' => session()->get('email'),
                'role' => session()->get('role'),
                'branch' => session()->get('branch'),
                'sub_branch' => session()->get('sub_branch'),
            ]
        ];

        return view('user/profile/index', $data);
    }
}
