
<?php

class DashboardController extends Controller {

    public function index() {

        $this->requirePermission('dashboard', 'read');

        $this->view("home");
    }
}

?>
