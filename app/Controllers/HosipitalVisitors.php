<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Hospitalvisitors;

class HosipitalVisitors extends BaseController
{
    /**
     * Display the main visitors dashboard view
     */
    public function index()
    {
        if (session()->get('isLoggedIn') && session()->get('role_id') == SUBMANAGER) {
            return view("HospitalVisitors/index");
        }
        return redirect()->to('/');
    }

    /**
     * Get list of all visitors in JSON format
     */
    public function hosipitalVisitorsList()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $model = new Hospitalvisitors();
        $visitors = $model->orderBy('id', 'DESC')->findAll();

        return $this->response->setJSON($visitors);
    }

    /**
     * Create a new visitor
     */
    public function createHosipitalVisitors()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $model = new Hospitalvisitors();

        // 1. Validation rules
        $validationRules = [
            'visitor_name'   => 'required|min_length[3]|max_length[100]',
            'visitor_mobile' => 'required|min_length[10]|max_length[15]',
            'age'            => 'required|numeric|greater_than[0]',
            'address'        => 'required|max_length[255]',
            'place'          => 'required|max_length[255]',
            'city'           => 'required|max_length[255]',
            'state'          => 'required|max_length[255]',
            'country'        => 'required|max_length[255]',
            'pincode'        => 'required|max_length[20]',
        ];

        if ($this->request->getPost('email')) {
            $validationRules['email'] = 'valid_email|max_length[255]';
        }

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // 2. Check for unique visitor mobile
        $mobile = $this->request->getPost('visitor_mobile');
        $existing = $model->where('visitor_mobile', $mobile)->first();
        if ($existing) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => ['visitor_mobile' => 'This mobile number is already registered.']
            ]);
        }

        // 3. Handle file upload
        $img = $this->request->getFile('visitor_image');
        if (!$img || !$img->isValid()) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => ['visitor_image' => 'Visitor photo is required.']
            ]);
        }

        // Create directory if not exists
        $uploadDir = FCPATH . 'uploads/visitors';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newName = $img->getRandomName();
        if (!$img->move($uploadDir, $newName)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save the uploaded image.'
            ]);
        }

        $imagePath = 'uploads/visitors/' . $newName;

        // 4. Data Insertion within a Database Transaction
        $db = \Config\Database::connect();
        $db->transStart();

        $data = [
            'medical_number'     => 'PENDING', // Will update immediately with generated MR number
            'visitor_name'       => $this->request->getPost('visitor_name'),
            'visitor_mobile'     => $mobile,
            'age'                => $this->request->getPost('age'),
            'email'              => $this->request->getPost('email') ?: null,
            'address'            => $this->request->getPost('address'),
            'place'              => $this->request->getPost('place'),
            'city'               => $this->request->getPost('city'),
            'state'              => $this->request->getPost('state'),
            'country'            => $this->request->getPost('country'),
            'pincode'            => $this->request->getPost('pincode'),
            'visitor_image'      => $imagePath,
            'visitor_created_by' => session()->get('user_id') ?: 1,
            'visitor_updated_by' => session()->get('user_id') ?: 1,
        ];

        $insertedId = $model->insert($data);
        if ($insertedId) {
            // Generate formatted Medical Number: MN-00000001
            $medicalNumber = sprintf("MN-%08d", $insertedId);
            $model->update($insertedId, ['medical_number' => $medicalNumber]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            // Rollback uploaded image if insert fails
            if (file_exists($uploadDir . '/' . $newName)) {
                unlink($uploadDir . '/' . $newName);
            }
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Database error occurred. Failed to register visitor.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Visitor registered successfully. MR Number: ' . ($medicalNumber ?? '')
        ]);
    }

    /**
     * Update an existing visitor
     */
    public function updateHosipitalVisitors()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');
        if (empty($id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid Request. Visitor ID is missing.'
            ]);
        }

        $model = new Hospitalvisitors();
        $visitor = $model->find($id);
        if (!$visitor) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Visitor not found.'
            ]);
        }

        // 1. Validation rules
        $validationRules = [
            'visitor_name'   => 'required|min_length[3]|max_length[100]',
            'visitor_mobile' => 'required|min_length[10]|max_length[15]',
            'age'            => 'required|numeric|greater_than[0]',
            'address'        => 'required|max_length[255]',
            'place'          => 'required|max_length[255]',
            'city'           => 'required|max_length[255]',
            'state'          => 'required|max_length[255]',
            'country'        => 'required|max_length[255]',
            'pincode'        => 'required|max_length[20]',
        ];

        if ($this->request->getPost('email')) {
            $validationRules['email'] = 'valid_email|max_length[255]';
        }

        if (!$this->validate($validationRules)) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // 2. Check for unique visitor mobile
        $mobile = $this->request->getPost('visitor_mobile');
        $existing = $model->where('visitor_mobile', $mobile)->where('id !=', $id)->first();
        if ($existing) {
            return $this->response->setJSON([
                'status' => 'validation_error',
                'errors' => ['visitor_mobile' => 'This mobile number is already registered by another visitor.']
            ]);
        }

        // 3. Handle file upload (optional for update)
        $img = $this->request->getFile('visitor_image');
        $imagePath = $visitor['visitor_image'];

        if ($img && $img->isValid()) {
            $uploadDir = FCPATH . 'uploads/visitors';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newName = $img->getRandomName();
            if ($img->move($uploadDir, $newName)) {
                // Delete the old file if it exists and path is valid
                if (!empty($visitor['visitor_image'])) {
                    $oldFilePath = FCPATH . $visitor['visitor_image'];
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $imagePath = 'uploads/visitors/' . $newName;
            }
        }

        // 4. Perform update
        $data = [
            'visitor_name'       => $this->request->getPost('visitor_name'),
            'visitor_mobile'     => $mobile,
            'age'                => $this->request->getPost('age'),
            'email'              => $this->request->getPost('email') ?: null,
            'address'            => $this->request->getPost('address'),
            'place'              => $this->request->getPost('place'),
            'city'               => $this->request->getPost('city'),
            'state'              => $this->request->getPost('state'),
            'country'            => $this->request->getPost('country'),
            'pincode'            => $this->request->getPost('pincode'),
            'visitor_image'      => $imagePath,
            'visitor_updated_by' => session()->get('user_id') ?: 1,
        ];

        if ($model->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Visitor details updated successfully.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to update visitor details.'
        ]);
    }

    /**
     * Delete an existing visitor
     */
    public function deleteHosipitalVisitors()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized Access.'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');
        if (empty($id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid Request. Visitor ID is missing.'
            ]);
        }

        $model = new Hospitalvisitors();
        $visitor = $model->find($id);

        if (!$visitor) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Visitor not found.'
            ]);
        }

        // Delete associated image file first
        if (!empty($visitor['visitor_image'])) {
            $filePath = FCPATH . $visitor['visitor_image'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete database row
        if ($model->delete($id)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Visitor deleted successfully.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Failed to delete visitor.'
        ]);
    }
}
