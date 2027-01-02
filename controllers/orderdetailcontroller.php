<?php
 
class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;
 
    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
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
 
    
    public function index($orderNum = null) {
        $this->requirePermission('orderdetails', 'read');
        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }

        $_SESSION['current_order_num'] = $orderNum;

        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash" => $flash
        ]);
    }
 
    public function save() {
        $this->requirePermission('orderdetails', 'create');
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $data = $_POST;
        $this->detailModel->create($data);
        $this->flash('Order Details created successfully.', 'success');
        $this->index($_SESSION['current_order_num']);
    }
 
    public function edit($id) {
        $this->requirePermission('orderdetails', 'update');
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
 
        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }
 
    public function update() {
        $this->requirePermission('orderdetails', 'update');
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $data = $_POST;
        $this->detailModel->update($data);
        $this->flash('Order Details updated successfully.', 'success');
        $this->index($_SESSION['current_order_num']);
    }
 
    public function delete($id) {
        $this->requirePermission('orderdetails', 'delete');
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $this->detailModel->delete($id);
        $this->flash('Order Details deleted successfully.', 'danger');
        $this->index($_SESSION['current_order_num']);
    }
}
 
?>