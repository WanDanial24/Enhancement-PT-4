<?php
 
class ProductController extends Controller {
    private $model;
 
    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }
 
    public function index() {
        $this->requirePermission('products', 'read');
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    public function save() {
        $this->requirePermission('products', 'create');
        $data = $_POST;
        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $this->requirePermission('products', 'update');
        $aproduct = $this->model->readById($id);
    
        if (!$aproduct) {
            exit;
        }
    
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requirePermission('products', 'update');
        $data = $_POST;
        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $this->requirePermission('products', 'delete');
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
 
?>