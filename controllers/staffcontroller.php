
<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Validate staff form data
    private function validateStaff($data, $isNew = true) {

        $requiredFields = [
            'staff_num',
            'staff_name',
            'staff_phone',
            'staff_email',
            'staff_role'
        ];

        foreach ($requiredFields as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                return false;
            }
        }

        // Password is required when creating a staff account
        if ($isNew && empty($data['staff_password'])) {
            return false;
        }

        // Validate email address
        if (!filter_var($data['staff_email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Only allow the two specified roles
        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'], true)) {
            return false;
        }

        return true;
    }

    // READ all staff records
    public function index() {
        $this->requirePermission('staffs', 'read');
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    // CREATE a new staff
    public function save() {
        $this->requirePermission('staffs', 'create');
        $data = $_POST;

        if (!$this->validateStaff($data, true)) {
            $this->flash('Please complete all required fields correctly.', 'danger');
            $this->index();
            return;
        }

        try {
            $result = $this->model->create($data);

            if ($result) {
                $this->flash('Staff created successfully.', 'success');
            } else {
                $this->flash('Unable to create staff.', 'danger');
            }

        } catch (PDOException $e) {
            $this->flash('Unable to create staff. Please check the Staff ID.', 'danger');
        }

        $this->index();
    }

    // EDIT an existing staff
    public function edit($id) {
        $this->requirePermission('staffs', 'update');
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            http_response_code(404);
            exit('Staff not found.');
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    // UPDATE an existing staff
    public function update() {
        $this->requirePermission('staffs', 'update');
        $data = $_POST;

        if (empty($data['original_staff_num']) ||
            !$this->validateStaff($data, false)) {

            $this->flash('Please complete all required fields correctly.', 'danger');
            $this->index();
            return;
        }

        try {
            $result = $this->model->update($data);

            if ($result) {
                $this->flash('Staff updated successfully.', 'success');
            } else {
                $this->flash('Unable to update staff.', 'danger');
            }

        } catch (PDOException $e) {
            $this->flash('Unable to update staff. Please check the Staff ID.', 'danger');
        }

        $this->index();
    }

    // DELETE a staff
    public function delete($id) {
        $this->requirePermission('staffs', 'delete');
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            http_response_code(404);
            exit('Staff not found.');
        }

        $this->model->delete($id);

        $this->flash('Staff deleted successfully.', 'danger');

        $this->index();
    }
}

?>
