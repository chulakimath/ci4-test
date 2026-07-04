<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AppointmentModel;
use App\Models\Hospitalvisitors;
use App\Models\Departments;

class Submanager extends BaseController
{
    /**
     * Index page for SubManager (Service Desk) - loads departments for dropdown
     */
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // Only allow SUBMANAGER role
        if (session()->get('role_id') != SUBMANAGER) {
            return redirect()->to('/');
        }

        $deptModel = new Departments();
        $departments = $deptModel->orderBy('name', 'ASC')->findAll();

        return view("SubManager/index", [
            'departments' => $departments
        ]);
    }

    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // Only allow SUBMANAGER role
        if (session()->get('role_id') != SUBMANAGER) {
            return redirect()->to('/');
        }

        $visitorModel = new Hospitalvisitors();
        $appointmentModel = new AppointmentModel();

        $data = [
            'totalVisitors'         => $visitorModel->countAllResults(),
            'totalAppointments'     => $appointmentModel->countAllResults(),
            'scheduledAppointments' => $appointmentModel->where('status', 1)->countAllResults(),
            'completedAppointments' => $appointmentModel->where('status', 2)->countAllResults(),
        ];

        return view("SubManager/dashboard", $data);
    }

    /**
     * Get doctors belonging to a specific department (AJAX GET)
     */
    public function getDoctorsByDepartment()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $departmentId = $this->request->getGet('department_id');
        if (empty($departmentId)) {
            return $this->response->setJSON([]);
        }

        $db = \Config\Database::connect();
        $doctors = $db->table('users')
            ->select('users.id, users.name')
            ->join('user_departments', 'user_departments.user_id = users.id')
            ->where('users.role_id', DOCTOR)
            ->where('user_departments.department_id', $departmentId)
            ->where('user_departments.status', 1)
            ->get()
            ->getResultArray();

        return $this->response->setJSON($doctors);
    }

    /**
     * Get hospital visitor details by medical number (AJAX GET)
     */
    public function getVisitorDetails()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $medicalNumber = $this->request->getGet('medical_number');
        if (empty($medicalNumber)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Medical number is required.']);
        }

        $visitorModel = new Hospitalvisitors();
        $visitor = $visitorModel->where('medical_number', $medicalNumber)->first();

        if (!$visitor) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Visitor not found.']);
        }

        return $this->response->setJSON([
            'status'        => 'success',
            'visitor_name'  => $visitor['visitor_name'],
            'age'           => $visitor['age'],
            'visitor_image' => $visitor['visitor_image']
        ]);
    }

    /**
     * Fetch list of all appointments with status != 0 (AJAX GET)
     */
    public function appointmentsList()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $db = \Config\Database::connect();
        $sql = "
            SELECT 
                a.id, 
                a.medical_number, 
                a.appointment_date, 
                a.appointment_time, 
                a.department_id, 
                a.doctor_id, 
                a.status,
                hv.visitor_name,
                hv.visitor_image,
                hv.age AS visitor_age,
                hv.visitor_mobile,
                hv.email AS visitor_email,
                hv.address AS visitor_address,
                hv.place AS visitor_place,
                hv.city AS visitor_city,
                hv.state AS visitor_state,
                hv.country AS visitor_country,
                hv.pincode AS visitor_pincode,
                d.name AS department_name, 
                u.name AS doctor_name
            FROM appointments a
            LEFT JOIN hospital_visitors hv ON hv.medical_number = a.medical_number
            LEFT JOIN departments d ON d.id = a.department_id
            LEFT JOIN users u ON u.id = a.doctor_id
            WHERE a.status != 0
            ORDER BY a.id DESC
        ";
        $query = $db->query($sql);
        $appointments = $query->getResultArray();

        return $this->response->setJSON($appointments);
    }

    /**
     * Create appointment (AJAX POST)
     */
    public function createAppointment()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $validationRules = [
            'medical_number'   => 'required',
            'appointment_date' => 'required|valid_date[Y-m-d]',
            'appointment_time' => 'required',
            'department_id'    => 'required|numeric',
            'doctor_id'        => 'required|numeric',
        ];

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $medicalNumber = $this->request->getPost('medical_number');

        // Check if visitor exists
        $visitorModel = new Hospitalvisitors();
        $visitor = $visitorModel->where('medical_number', $medicalNumber)->first();
        if (!$visitor) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => ['medical_number' => 'Visitor not found with this Medical Number.']
            ]);
        }

        $appointmentModel = new AppointmentModel();

        $data = [
            'medical_number'   => $medicalNumber,
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'department_id'    => $this->request->getPost('department_id'),
            'doctor_id'        => $this->request->getPost('doctor_id'),
            'status'           => 1, // Default = 1 (Appointment)
            'created_by'       => session()->get('user_id') ?: 1,
            'updated_by'       => session()->get('user_id') ?: 1,
        ];

        if ($appointmentModel->insert($data)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Appointment booked successfully!'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Failed to book appointment. Please try again.'
        ]);
    }

    /**
     * Update appointment (AJAX POST)
     */
    public function updateAppointment()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');
        if (empty($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid request. Appointment ID is missing.'
            ]);
        }

        $validationRules = [
            'appointment_date' => 'required|valid_date[Y-m-d]',
            'appointment_time' => 'required',
            'department_id'    => 'required|numeric',
            'doctor_id'        => 'required|numeric',
            'status'           => 'required|numeric',
        ];

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->find($id);
        if (!$appointment) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Appointment not found.'
            ]);
        }

        $data = [
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'department_id'    => $this->request->getPost('department_id'),
            'doctor_id'        => $this->request->getPost('doctor_id'),
            'status'           => $this->request->getPost('status'),
            'updated_by'       => session()->get('user_id') ?: 1,
        ];

        if ($appointmentModel->update($id, $data)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Appointment updated successfully!'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Failed to update appointment.'
        ]);
    }

    /**
     * Soft delete appointment (AJAX POST)
     */
    public function deleteAppointment()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');
        if (empty($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid request. Appointment ID is missing.'
            ]);
        }

        $appointmentModel = new AppointmentModel();
        $appointment = $appointmentModel->find($id);
        if (!$appointment) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Appointment not found.'
            ]);
        }

        // Set status to 0 (Soft Deleted)
        $data = [
            'status'     => 0,
            'updated_by' => session()->get('user_id') ?: 1
        ];

        if ($appointmentModel->update($id, $data)) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Appointment cancelled and soft-deleted successfully.'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Failed to delete appointment.'
        ]);
    }
}
