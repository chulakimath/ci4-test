<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AppointmentModel;
use App\Models\PrescriptionModel;
use App\Libraries\GoogleSheet;
use Config\Database as DB;

class Manager extends BaseController
{
    /**
     * Render the Doctor index page (only for DOCTOR role)
     */
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role_id') != DOCTOR) {
            return redirect()->to('/');
        }

        return view("Manager/index");
    }
    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if (session()->get('role_id') != DOCTOR) {
            return redirect()->to('/');
        }

        $doctorId = session()->get('user_id');
        $appointmentModel = new AppointmentModel();

        $data = [
            'totalAppointments'     => $appointmentModel->where('doctor_id', $doctorId)->countAllResults(),
            'scheduledAppointments' => $appointmentModel->where('doctor_id', $doctorId)->where('status', 1)->countAllResults(),
            'attendedAppointments'  => $appointmentModel->where('doctor_id', $doctorId)->where('status', 2)->countAllResults(),
            'cancelledAppointments' => $appointmentModel->where('doctor_id', $doctorId)->where('status', 3)->countAllResults(),
        ];

        return view("Manager/dashboard", $data);
    }

    /**
     * Fetch list of appointments assigned to this doctor (AJAX GET)
     */
    public function appointmentsList()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $doctorId = session()->get('user_id');
        $db = DB::connect();

        // Fetch only non-deleted (status != 0) appointments assigned to this doctor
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
                pr.symptoms,
                pr.diagnosis,
                pr.medications,
                pr.instructions
            FROM appointments a
            LEFT JOIN hospital_visitors hv ON hv.medical_number = a.medical_number
            LEFT JOIN departments d ON d.id = a.department_id
            LEFT JOIN prescription pr ON pr.appointment_id = a.id
            WHERE a.doctor_id = ? AND a.status != 0
            ORDER BY a.id DESC
        ";

        $query = $db->query($sql, [$doctorId]);
        $appointments = $query->getResultArray();

        return $this->response->setJSON($appointments);
    }

    /**
     * Add patient diagnosis & update appointment status (AJAX POST)
     */
    public function addDiagnosis()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $validationRules = [
            'appointment_id' => 'required|numeric',
            'medical_number' => 'required',
            'diagnosis'      => 'required|max_length[255]',
            'status'         => 'required|numeric',
        ];

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $appointmentId = $this->request->getPost('appointment_id');
        $medicalNumber = $this->request->getPost('medical_number');
        $newStatus     = $this->request->getPost('status');
        $doctorId      = session()->get('user_id');

        $db = DB::connect();
        $db->transStart();

        // 1. Insert prescription details
        $prescriptionModel = new PrescriptionModel();
        $prescriptionData = [
            'appointment_id' => $appointmentId,
            'medical_number' => $medicalNumber,
            'symptoms'       => $this->request->getPost('symptoms') ?: '',
            'diagnosis'      => $this->request->getPost('diagnosis'),
            'medications'    => $this->request->getPost('medications') ?: '',
            'instructions'   => $this->request->getPost('instructions') ?: '',
            'doctor_id'      => $doctorId,
            'status'         => 1, // Active
            'created_by'     => $doctorId,
            'updated_by'     => $doctorId
        ];
        $prescriptionModel->insert($prescriptionData);

        // 2. Update appointment status
        $appointmentModel = new AppointmentModel();
        $appointmentData = [
            'status'     => $newStatus,
            'updated_by' => $doctorId
        ];
        $appointmentModel->update($appointmentId, $appointmentData);

        $db->transComplete();
        $this->write_to_google_sheet([
            $medicalNumber,
            date('Y-m-d H:i:s'),
            $prescriptionData['medications']
        ]);

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Database error. Failed to save diagnosis and update appointment.'
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Diagnosis stored and appointment status updated successfully!'
        ]);
    }
    private function write_to_google_sheet($data)
    {
        $sheet = new GoogleSheet();

        $sheet->append(
            '1LxIpnJ-oqGl-rLRntCPYJkp-tE-YvVR05Qb6xxmWzEU',
            'prescription!A:C',
            $data
        );

        return "Done";
    }
}
