<?php
require_once 'models/User.php';

class UserController {
    public $error = "";
    public $user = null;

    public function handleRequest() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if (empty($name) || empty($phone) || empty($address)) {
                $this->error = "All fields are required!";
                return;
            }

            if (strlen($name) < 3) {
                $this->error = "Name must be at least 3 characters!";
                return;
            }

            if (!preg_match('/^[0-9]{10,13}$/', $phone)) {
                $this->error = "Phone must be 10-13 digits!";
                return;
            }

            $this->user = new User($name, $phone, $address);
        }
    }
}
?>