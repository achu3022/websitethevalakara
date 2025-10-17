<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

class AuthController extends BaseController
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

    public function login()
    {
        // If user is already logged in, redirect to appropriate dashboard
        if ($this->session->has('user_id')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Login - Family Directory',
            'validation' => $this->validation
        ];

        if ($this->request->getMethod() === 'post') {
            $loginInput = $this->request->getPost('login');
            $password = $this->request->getPost('password');

            // Determine if input is email or phone number
            $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);

            $rules = [
                'login' => 'required',
                'password' => 'required|min_length[6]'
            ];

            if ($isEmail) {
                $rules['login'] = 'required|valid_email';
            } else {
                $rules['login'] = 'required|numeric|min_length[10]|max_length[15]';
            }

            if ($this->validate($rules)) {
                // Try to find user by email or phone number
                $user = $this->userModel->getUserByEmailOrPhone($loginInput);

                if ($user && password_verify($password, $user['password'])) {
                    // Check if user is approved
                    if ($user['role'] === 'pending') {
                        $this->session->setFlashdata('error', 'Your account is pending approval. Please contact the administrator.');
                        return redirect()->to('/login');
                    }

                    // Set user session
                    $userData = [
                        'user_id' => $user['id'],
                        'email' => $user['email'],
                        'name' => $user['firstname'] . ' ' . $user['lastname'],
                        'role' => $user['role'],
                        'branch' => $user['branch'],
                        'sub_branch' => $user['sub_branch'],
                        'isLoggedIn' => true
                    ];

                    $this->session->set($userData);

                    return $this->redirectToDashboard();
                } else {
                    $this->session->setFlashdata('error', 'Invalid email/phone number or password');
                }
            }
        }

        return view('auth/login', $data);
    }


    public function logout(): RedirectResponse
    {
        $this->session->destroy();
        return redirect()->to('/login');
    }

    public function forgotPassword()
    {
        $data = [
            'title' => 'Forgot Password - Family Directory',
            'validation' => $this->validation
        ];

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'email' => 'required|valid_email'
            ];

            if ($this->validate($rules)) {
                $email = $this->request->getPost('email');
                $user = $this->userModel->where('email', $email)->first();

                if ($user) {
                    // Generate reset token and send email
                    $token = bin2hex(random_bytes(32));
                    // TODO: Implement password reset email sending
                    $this->session->setFlashdata('success', 'Password reset instructions have been sent to your email.');
                    return redirect()->to('/forgot-password');
                } else {
                    $this->session->setFlashdata('error', 'No account found with that email address.');
                }
            }
        }

        return view('auth/forgot_password', $data);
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
