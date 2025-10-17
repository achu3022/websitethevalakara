<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class PublicController extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();

        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => lang('Public/Home.title'),
        ];

        return view('public/home', $data);
    }

    public function about()
    {
        $data = [
            'title' => lang('Public/About.title'),
        ];

        return view('public/about', $data);
    }

    public function contact()
    {
        $data = [
            'title' => lang('Public/Contact.title'),
        ];

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'phone' => 'required|min_length[10]',
                'subject' => 'required|min_length[5]',
                'message' => 'required|min_length[10]'
            ];

            if ($this->validate($rules)) {
                // In a real application, you would send an email here
                // For now, we'll just show a success message
                $this->session->setFlashdata('success', lang('Public/Contact.messages.success'));
                return redirect()->to('/contact');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('public/contact', $data);
    }

    public function directory()
    {
        $filters = [
            'branch' => $this->request->getGet('branch'),
            'sub_branch' => $this->request->getGet('sub_branch'),
            'search' => $this->request->getGet('search'),
        ];

        $perPage = $this->request->getGet('per_page') ?? 12;

        // Get approved users with filters and pagination
        $result = $this->userModel->getApprovedUsers(
            $filters,
            $perPage,
            $this->request->getGet('page') ?? 1
        );

        $data = [
            'title' => lang('Public/Directory.title'),
            'search' => $filters['search'],
            'selectedBranch' => $filters['branch'],
            'selectedSubBranch' => $filters['sub_branch'],
            'perPage' => $perPage,
            'branches' => $this->userModel->getBranches(),
            'subBranches' => $this->userModel->getSubBranches(),
        ];

        $data = array_merge($data, $result);

        return view('public/directory', $data);
    }

    public function switchLanguage($lang = 'ml')
    {
        if (in_array($lang, ['ml', 'en'])) {
            $this->session->set('lang', $lang);
        }

        return redirect()->back();
    }

    public function viewProfile($id = null)
    {
        $user = $this->userModel->where('id', $id)
                               ->where('role', 'normal')
                               ->first();

        if (!$user) {
            return redirect()->to('/directory')->with('error', 'Profile not found');
        }

        $data = [
            'title' => lang('Public/Directory.view_profile') . ' - ' . $user['firstname'] . ' ' . $user['lastname'],
            'profile' => $user
        ];

        return view('public/profile', $data);
    }
}