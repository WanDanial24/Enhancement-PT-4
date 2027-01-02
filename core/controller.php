
<?php

class Controller {

    protected function model($model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);
        require "views/$view.php";
    }

    // Check whether the logged-in staff member has permission
    protected function requirePermission($module, $action) {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // User must be logged in
        if (!isset($_SESSION['staff'])) {
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $role = $_SESSION['staff']['staff_role'];

        // Define permissions for each role
        $permissions = [
            'Admin' => [
                'products' => ['create', 'read', 'update', 'delete'],
                'productdetails' => ['read'],
                'staffs' => ['create', 'read', 'update', 'delete'],
                'customers' => ['create', 'read', 'update', 'delete'],
                'orders' => ['create', 'read', 'update', 'delete'],
                'orderdetails' => ['create', 'read', 'update', 'delete'],
                'invoice' => ['read'],
                'dashboard' => ['read']
            ],

            'Normal Staff' => [
                'products' => ['read'],
                'productdetails' => ['read'],
                'orders' => ['create', 'read', 'update', 'delete'],
                'orderdetails' => ['create', 'read', 'update', 'delete'],
                'invoice' => ['read']
            ]
        ];

        // Check permission
        if (
            !isset($permissions[$role][$module]) ||
            !in_array($action, $permissions[$role][$module], true)
        ) {
            http_response_code(403);
            exit("Access denied. You do not have the necessary permission.");
        }
    }
}

?>
