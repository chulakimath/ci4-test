<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Users extends ResourceController
{
    protected $format = 'json';

    // GET /users
    public function index()
    {
        $db = \Config\Database::connect();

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

        return $this->respond($users);
    }

    // POST /user_create
    public function create()
    {
        $db = \Config\Database::connect();

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $age = $this->request->getPost('age');
        $role_id = $this->request->getPost('role_id');
        $password = $this->request->getPost('password');
        $department_id = $this->request->getPost('department_id');

        // Validation
        $errors = [];
        if (empty($name)) $errors['name'] = 'Name is required.';

        if (empty($email)) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } else {
            // Check if email already exists
            $existing = $db->query("SELECT id FROM users WHERE email = ? LIMIT 1", [$email])->getRow();
            if ($existing) {
                $errors['email'] = 'This email address is already in use.';
            }
        }

        if (empty($age)) {
            $errors['age'] = 'Age is required.';
        } elseif (!is_numeric($age) || $age <= 0) {
            $errors['age'] = 'Age must be a positive number.';
        }

        if (empty($role_id)) {
            $errors['role_id'] = 'Role is required.';
        }

        if (empty($password)) {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if (empty($department_id)) {
            $errors['department_id'] = 'Department is required.';
        }

        if (!empty($errors)) {
            return $this->respond([
                'status' => 'validation_error',
                'errors' => $errors
            ]);
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert User using Raw Query
        $db->query("
            INSERT INTO users (name, email, age, password, role_id) 
            VALUES (?, ?, ?, ?, ?)
        ", [$name, $email, $age, $hashedPassword, $role_id]);

        $userId = $db->insertID();

        // Insert User Department Pivot record
        if (!empty($department_id)) {
            $db->query("
                INSERT INTO user_departments (user_id, department_id) 
                VALUES (?, ?)
            ", [$userId, $department_id]);
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'User created successfully!'
        ]);
    }

    // POST /user_update
    public function update($id = null)
    {
        $id = $id ?? $this->request->getPost('id');

        if (empty($id)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'User ID is missing.'
            ]);
        }

        $db = \Config\Database::connect();

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $age = $this->request->getPost('age');
        $role_id = $this->request->getPost('role_id');
        $password = $this->request->getPost('password'); // Optional
        $department_id = $this->request->getPost('department_id');

        // Validation
        $errors = [];
        if (empty($name)) $errors['name'] = 'Name is required.';

        if (empty($email)) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } else {
            // Check if email belongs to someone else
            $existing = $db->query("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1", [$email, $id])->getRow();
            if ($existing) {
                $errors['email'] = 'This email address is already in use by another user.';
            }
        }

        if (empty($age)) {
            $errors['age'] = 'Age is required.';
        } elseif (!is_numeric($age) || $age <= 0) {
            $errors['age'] = 'Age must be a positive number.';
        }

        if (empty($role_id)) {
            $errors['role_id'] = 'Role is required.';
        }

        if (!empty($password) && strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if (empty($department_id)) {
            $errors['department_id'] = 'Department is required.';
        }

        if (!empty($errors)) {
            return $this->respond([
                'status' => 'validation_error',
                'errors' => $errors
            ]);
        }

        // Update User using Raw Query
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $db->query("
                UPDATE users 
                SET name = ?, email = ?, age = ?, password = ?, role_id = ? 
                WHERE id = ?
            ", [$name, $email, $age, $hashedPassword, $role_id, $id]);
        } else {
            $db->query("
                UPDATE users 
                SET name = ?, email = ?, age = ?, role_id = ? 
                WHERE id = ?
            ", [$name, $email, $age, $role_id, $id]);
        }

        // Update user_departments pivot table:
        // 1. Delete previous associations
        $db->query("DELETE FROM user_departments WHERE user_id = ?", [$id]);

        // 2. Insert new association
        if (!empty($department_id)) {
            $db->query("
                INSERT INTO user_departments (user_id, department_id) 
                VALUES (?, ?)
            ", [$id, $department_id]);
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'User updated successfully!'
        ]);
    }

    // POST /user_delete
    public function delete($id = null)
    {
        $id = $id ?? $this->request->getPost('id');

        if (empty($id)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'User ID is missing.'
            ]);
        }

        $db = \Config\Database::connect();

        // Delete pivot associations
        $db->query("DELETE FROM user_departments WHERE user_id = ?", [$id]);

        // Delete user
        $db->query("DELETE FROM users WHERE id = ?", [$id]);

        return $this->respond([
            'status' => 'success',
            'message' => 'User deleted successfully!'
        ]);
    }
}
