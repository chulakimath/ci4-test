<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;
use App\Models\Roles;
use App\Models\Departments;
use App\Models\Hospitalvisitors;
use App\Models\AppointmentModel;
use Config\Database as DB;

class Admin extends ResourceController
{

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $roleModel = new Roles();
        $userModel = new UserModel();
        $departmentModel = new Departments();

        $roles = $roleModel->where('id !=', ADMIN)->findAll();
        $departments = $departmentModel->findAll();

        return view('Admin/index', ['roles' => $roles, 'departments' => $departments]);
    }
    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $userModel = new UserModel();
        $visitorModel = new Hospitalvisitors();
        $appointmentModel = new AppointmentModel();

        $data = [
            'totalUsers'            => $userModel->where('role_id !=', 1)->countAllResults(),
            'totalVisitors'         => $visitorModel->countAllResults(),
            'totalAppointments'     => $appointmentModel->countAllResults(),
            'completedAppointments' => $appointmentModel->where('status', 2)->countAllResults(),
        ];

        return view('Admin/dashboard', $data);
    }

    public function departments()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('Admin/departments');
    }

    public function departmentsList()
    {
        $this->format = 'json';
        $db = DB::connect();
        $query = $db->query("SELECT * FROM departments");
        return $this->respond($query->getResultArray());
    }

    public function createDepartment()
    {
        $this->format = 'json';
        $db = DB::connect();

        $name = $this->request->getPost('name');

        if (empty($name)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Department name is required.'
            ]);
        }

        $existing = $db->query("SELECT id FROM departments WHERE name = ? LIMIT 1", [$name])->getRow();
        if ($existing) {
            return $this->respond([
                'status' => 'error',
                'message' => 'This department already exists.'
            ]);
        }

        $db->query("INSERT INTO departments (name, status) VALUES (?, 1)", [$name]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Department created successfully!'
        ]);
    }

    public function updateDepartment()
    {
        $this->format = 'json';
        $db = DB::connect();

        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');

        if (empty($id) || empty($name)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'All fields are required.'
            ]);
        }

        $existing = $db->query("SELECT id FROM departments WHERE name = ? AND id != ? LIMIT 1", [$name, $id])->getRow();
        if ($existing) {
            return $this->respond([
                'status' => 'error',
                'message' => 'This department name is already in use.'
            ]);
        }

        $db->query("UPDATE departments SET name = ? WHERE id = ?", [$name, $id]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Department updated successfully!'
        ]);
    }

    public function deleteDepartment()
    {
        $this->format = 'json';
        $db = DB::connect();

        $id = $this->request->getPost('id');

        if (empty($id)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Department ID is missing.'
            ]);
        }

        $db->query("DELETE FROM user_departments WHERE department_id = ?", [$id]);
        $db->query("DELETE FROM departments WHERE id = ?", [$id]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Department deleted successfully!'
        ]);
    }
}
