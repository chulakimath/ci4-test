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
                return redirect()->to('admin_dashboard');
            } else if ($role == DOCTOR) {
                return redirect()->to('manager_dashboard');
            } else if ($role == SUBMANAGER) {
                return redirect()->to('submanager_dashboard');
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

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $validation = Services::validation();
        $rules = [
            'username' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Username is required.'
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

        $user = $this->model->where('email', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Invalid username or password.'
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
