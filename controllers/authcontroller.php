
<?php

class AuthController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("authmodel");
        require_once "core/config.php";
    }

    // Display login page
    public function index() {

        if (isset($_SESSION['staff'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        $this->view("login");
    }

    // Verify Cloudflare CAPTCHA
    private function verifyCaptcha($token) {

        if (empty($token)) {
            return false;
        }

        $data = [
            'secret' => TURNSTILE_SECRET_KEY,
            'response' => $token
        ];

        if (!empty($_SERVER['REMOTE_ADDR'])) {
            $data['remoteip'] = $_SERVER['REMOTE_ADDR'];
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            curl_close($curl);
            return false;
        }

        curl_close($curl);

        $result = json_decode($response, true);

        return !empty($result['success']);
    }

    // Process login
    public function login() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "authcontroller");
            exit;
        }

        $staff_num = trim($_POST['staff_num'] ?? '');
        $password = $_POST['staff_password'] ?? '';
        $captcha = $_POST['cf-turnstile-response'] ?? '';

        $error = '';

        // Check empty fields
        if ($staff_num === '' || $password === '') {

            $error = "Please enter your Staff ID and password.";

        }

        // Verify CAPTCHA
        elseif (!$this->verifyCaptcha($captcha)) {

            $error = "CAPTCHA verification failed. Please try again.";

        }

        else {

            // Find staff account
            $staff = $this->model->findByStaffNum($staff_num);

            // Verify MD5 password
            if ($staff && hash_equals(
                $staff['fld_staff_password'],
                md5($password)
            )) {

                // Regenerate session ID
                session_regenerate_id(true);

                // Store authenticated staff information
                $_SESSION['staff'] = [
                    'staff_num' => $staff['fld_staff_num'],
                    'staff_name' => $staff['fld_staff_name'],
                    'staff_email' => $staff['fld_staff_email'],
                    'staff_role' => $staff['fld_staff_role']
                ];

                header("Location: " . BASE_URL);
                exit;

            } else {

                $error = "Incorrect Staff ID or password.";

            }
        }

        $this->view("login", [
            "error" => $error
        ]);
    }

    // Logout
    public function logout() {

        $_SESSION = [];

        session_destroy();

        header("Location: " . BASE_URL . "authcontroller");
        exit;
    }
}

?>
