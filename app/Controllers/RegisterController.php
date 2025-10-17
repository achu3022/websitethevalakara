<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use Config\Services;

class RegisterController extends BaseController
{
    protected $userModel;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        $this->validation = Services::validation();

        helper(['form', 'url', 'security']);
    }

    public function create()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->has('user_id')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Register - Family Directory',
            'validation' => $this->validation
        ];

        return view('auth/register', $data);
    }

    public function store()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->has('user_id')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Register - Family Directory',
            'validation' => $this->validation
        ];

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'firstname' => 'required|alpha_numeric_space|min_length[2]|max_length[100]',
                'middlename' => 'permit_empty|alpha_numeric_space|max_length[100]',
                'lastname' => 'required|alpha_numeric_space|min_length[2]|max_length[100]',
                'email' => 'required|valid_email',
                'password' => 'required|min_length[6]|matches[password_confirm]',
                'password_confirm' => 'required|matches[password]',
                'whatsapp_number' => 'required|numeric|min_length[10]|max_length[15]|is_unique[users.whatsapp_number]',
                'contact_number' => 'required|numeric|min_length[10]|max_length[15]|is_unique[users.contact_number]',
                'address' => 'required|min_length[10]',
                'branch' => 'required',
                'sub_branch' => 'required',
            ];

            if ($this->validate($rules)) {
                $userData = [
                    'firstname' => $this->request->getPost('firstname'),
                    'middlename' => $this->request->getPost('middlename'),
                    'lastname' => $this->request->getPost('lastname'),
                    'email' => $this->request->getPost('email'),
                    'password' => $this->request->getPost('password'),
                    'whatsapp_number' => $this->request->getPost('whatsapp_number'),
                    'contact_number' => $this->request->getPost('contact_number'),
                    'address' => $this->request->getPost('address'),
                    'branch' => $this->request->getPost('branch'),
                    'sub_branch' => $this->request->getPost('sub_branch'),
                    'role' => 'pending',
                ];

                if ($this->userModel->save($userData)) {
                    $this->session->setFlashdata('success', 'Registration successful! Your account is pending approval.');
                    return redirect()->to('/login');
                } else {
                    $this->session->setFlashdata('error', 'Failed to register. Please try again.');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('auth/register', $data);
    }

    protected function redirectToDashboard()
    {
        if ($this->session->get('role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/dashboard');
        }
    }
}