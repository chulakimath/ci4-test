<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database as DB;

class UserController extends BaseController
{
    public function usersList()
    {
        $db = DB::connect();

        $sql = "
            SELECT 
                u.id, 
                u.name, 
                u.email, 
                u.age, 
                u.role_id, 
                r.name AS role_name, 
                GROUP_CONCAT(d.name) AS department_names, 
                GROUP_CONCAT(d.id) AS department_ids
            FROM users u
            LEFT JOIN roles r ON r.id = u.role_id
            LEFT JOIN user_departments ud ON ud.user_id = u.id
            LEFT JOIN departments d ON d.id = ud.department_id
            WHERE r.id != " . ADMIN . "
            GROUP BY u.id   
        ";

        $query = $db->query($sql);
        $users = $query->getResultArray();
        // $db->close();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Users fetched successfully',
            'data' => $users
        ]);
    }
}
