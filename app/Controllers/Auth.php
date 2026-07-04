<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;
use Config\Services;

class Auth extends ResourceController
{
    protected $modelName = UserModel::class;
    protected $format = "json";

    public function index()
    {
        if (session()->get('isLoggedIn')) {
            // return redirect()->to('admin');
            $role = session()->get('role_id');
            if ($role == ADMIN) {
                return redirect()->to('admin');
            } else if ($role == DOCTOR) {
                return redirect()->to('manager');
            } else if ($role == SUBMANAGER) {
                return redirect()->to('submanager');
            } else if ($role == STAFF) {
                return redirect()->to('staff');
            } else if ($role == OPERATOR) {
                return redirect()->to('operator');
            }
        }
        return view('Auth/login');
    }

    public function loginProcess()
    {
        $this->format = 'json';

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $validation = Services::validation();
        $rules = [
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required' => 'Email address is required.',
                    'valid_email' => 'Please enter a valid email address.'
                ]
            ],
            'password' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Password is required.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'status'  => 'validation_error',
                'errors'  => $validation->getErrors()
            ]);
        }

        $user = $this->model->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Invalid email or password.'
            ]);
        }

        $session = session();
        $session->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'role_id'    => $user['role_id']
        ]);

        return $this->respond([
            'status'   => 'success',
            'message'  => 'Login successful! Redirecting...',
            'redirect' => base_url('/')
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
