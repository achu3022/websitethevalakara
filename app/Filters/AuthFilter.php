<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Check if user is logged in
        if (!$session->has('user_id') || !$session->has('user_email')) {
            return redirect()->to('/login')->with('error', 'Please login to access this page');
        }

        // Check if user account is approved (role is 'normal')
        $userModel = model('UserModel');
        $user = $userModel->find($session->get('user_id'));

        if (!$user || $user['role'] !== 'normal') {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Your account is not approved yet');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}