<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AppointmentModel;
use App\Models\Departments;
use App\Models\Hospitalvisitors;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{
    protected UserModel $userModel;
    protected Hospitalvisitors $visitorModel;
    protected AppointmentModel $appointmentModel;
    protected Departments $departmentModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->visitorModel = new Hospitalvisitors();
        $this->appointmentModel = new AppointmentModel();
        $this->departmentModel = new Departments();
    }
    public function dashboard()
    {

        $data = [
            'totalUsers'            => $this->userModel->where('role_id !=', 1)->countAllResults(),
            'totalVisitors'         => $this->visitorModel->countAllResults(),
            'totalAppointments'     => $this->appointmentModel->countAllResults(),
            'completedAppointments' => $this->appointmentModel->where('status', 2)->countAllResults(),
        ];
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => $data
        ]);
    }
    public function departmentsList()
    {
        $departments = $this->departmentModel->findAll();
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => $departments
        ]);
    }
    public function createDepartment()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            "name" => [
                "rules" => "required",
                "errors" => [
                    "required" => "Department name is required."
                ]
            ]
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Validation error.',
                'errors' => $this->validator->getErrors()
            ]);
        }
        $exist = $this->departmentModel->where('name', $data['name'])->countAllResults();
        if ($exist > 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Department already exists',
            ]);
        }
        $insertData = ['name' => $data['name']];
        $response = $this->departmentModel->insert($insertData);
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Department created successfully',
            'data' => $insertData,
            'id' => $response
        ]);
    }
    public function updateDepartment()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'id' => [
                "rules" => "required",
                "errors" => [
                    "required" => "Department ID is required."
                ]
            ],
            "name" => [
                "rules" => "required",
                "errors" => [
                    "required" => "Department name is required."
                ]
            ]
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Validation error.',
                'errors' => $this->validator->getErrors()
            ]);
        }
        $exist = $this->departmentModel->where('name', $data['name'])->where('id !=', $data['id'])->countAllResults();
        if ($exist > 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Department already exists',
            ]);
        }
        $this->departmentModel->update($data['id'], $data);
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Department updated successfully',
            'data' => $data
        ]);
    }
    public function deleteDepartment()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'id' => [
                "rules" => "required",
                "errors" => [
                    "required" => "Department ID is required."
                ]
            ],
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Validation error.',
                'errors' => $this->validator->getErrors()
            ]);
        }
        $isExist = $this->departmentModel->where('id', $data['id'])->countAllResults();
        if ($isExist == 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Department not found',
            ]);
        }
        $response = $this->departmentModel->where('id', $data['id'])->delete();
        if (!$response) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Something went wrong',
            ]);
        }
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Department deleted successfully',
            'data' => $data,
        ]);
    }
}
