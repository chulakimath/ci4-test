<?php

use App\Controllers\Admin;
use CodeIgniter\Router\RouteCollection;
use App\Controllers\Api\AuthController;
use App\Controllers\Api\AdminController;
use App\Controllers\Api\UserController;

/** @var RouteCollection $routes */
$routes->get("/", "Auth::index");
// $routes->get("/", "Home::index");

$routes->post("/login", "Auth::loginProcess");
$routes->get("/logout", "Auth::logout");

$routes->get("/users", "Users::index");
$routes->post("/user_create", "Users::create");
$routes->post("/user_update", "Users::update");
$routes->post("/user_delete", "Users::delete");

$routes->get("/departments", "Admin::departments");
$routes->get("/departments_list", "Admin::departmentsList");
$routes->post("/department_create", "Admin::createDepartment");
$routes->post("/department_update", "Admin::updateDepartment");
$routes->post("/department_delete", "Admin::deleteDepartment");

$routes->get("/admin", "Admin::index");
$routes->get("/admin_dashboard", "Admin::dashboard");

// MANAGER
$routes->get("/manager", "Manager::index");
$routes->get("/manager_dashboard", "Manager::dashboard");

// service Desk
$routes->get("/submanager", "Submanager::index");
$routes->get("/submanager_dashboard", "Submanager::dashboard");

// Appointments flat routes
$routes->get("/get_doctors_for_appointment", "Submanager::getDoctorsByDepartment");
$routes->get("/get_visitor_for_appointment", "Submanager::getVisitorDetails");
$routes->get("/appointments_list", "Submanager::appointmentsList");
$routes->post("/appointment_create", "Submanager::createAppointment");
$routes->post("/appointment_update", "Submanager::updateAppointment");
$routes->post("/appointment_delete", "Submanager::deleteAppointment");

// Doctor (Manager) flat routes
$routes->get("/doctor_appointments_list", "Manager::appointmentsList");
$routes->post("/doctor_add_diagnosis", "Manager::addDiagnosis");

//Hosipital visitorss
$routes->get("/hosipital_visitors", "HosipitalVisitors::index");
$routes->get("/hosipital_visitors_list", "HosipitalVisitors::hosipitalVisitorsList");
$routes->post("/hosipital_visitors_create", "HosipitalVisitors::createHosipitalVisitors");
$routes->post("/hosipital_visitors_update", "HosipitalVisitors::updateHosipitalVisitors");
$routes->post("/hosipital_visitors_delete", "HosipitalVisitors::deleteHosipitalVisitors");


// APIs for mobile app
$routes->group("api", function ($routes) {
    $routes->post("login", [AuthController::class, "login"]);
});
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    // $routes->post('logout', [AuthController::class, 'logout']);
    $routes->get('me', [AuthController::class, 'profile']);
    $routes->get('admin/dashboard', [AdminController::class, 'dashboard']);
    $routes->get('departmentsList', [AdminController::class, 'departmentsList']);
    $routes->post('create_department', [AdminController::class, 'createDepartment']);
    $routes->post('update_department', [AdminController::class, 'updateDepartment']);
    $routes->post('delete_department', [AdminController::class, 'deleteDepartment']);

    $routes->get('users_list', [UserController::class, 'usersList']);
    $routes->post('create_user', [Admin::class, 'createUser']);
    $routes->post('update_user', [Admin::class, 'updateUser']);
    $routes->post('delete_user', [Admin::class, 'deleteUser']);
});
