<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JWTService;
use App\Models\UserModel;
use Config\Services;

class AuthController extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function login()
    {

        $data = $this->request->getJSON(true); //impo
        $username = $data['username'];
        $password = $data['password'];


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
            return $this->response->setJSON([
                'status'  => 'validation_error',
                'errors'  => $validation->getErrors()
            ]);
        }


        $user = $this->model->where('email', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid username or password.'
            ]);
        }

        $token = JWTService::generate([
            'id' => $user['id'],
            'name' => $user['name'],
            'role_id' => $user['role_id'],
            'email' => $user['email']
        ]);

        return $this->response->setJSON([
            'token' => $token
        ]);
    }
    public function profile()
    {
        $user = $this->request->user;
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => $user
        ]);
    }
}
