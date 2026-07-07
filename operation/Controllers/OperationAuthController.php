<?php

namespace Operation\Controllers;

use Config\Database;
use PDO;

class OperationAuthController {
    /**
     * Handle operation staff login form rendering and validation
     */
    public function login() {
        if (isset($_SESSION['operation_logged_in'])) {
            header('Location: ' . OPERATION_URL);
            exit();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($email && $password) {
                $db = Database::getConnection();
                $stmt = $db->prepare("SELECT * FROM employees WHERE email = :email AND role = 'Operation' LIMIT 1");
                $stmt->execute([':email' => $email]);
                $employee = $stmt->fetch();

                if ($employee && password_verify($password, $employee['password_hash'])) {
                    $_SESSION['operation_logged_in'] = true;
                    $_SESSION['operation_employee_id'] = $employee['id'];
                    $_SESSION['operation_employee_name'] = $employee['name'];
                    $_SESSION['operation_employee_email'] = $employee['email'];
                    
                    header('Location: ' . OPERATION_URL);
                    exit();
                } else {
                    $error = 'Invalid email, password, or role authorization.';
                }
            } else {
                $error = 'Please fill in all fields.';
            }
        }

        // Render login view directly
        require_once __DIR__ . '/../Views/login.php';
    }

    /**
     * Handle logging out and terminating session
     */
    public function logout() {
        unset($_SESSION['operation_logged_in']);
        unset($_SESSION['operation_employee_id']);
        unset($_SESSION['operation_employee_name']);
        unset($_SESSION['operation_employee_email']);
        session_destroy();
        header('Location: ' . OPERATION_URL . '/login');
        exit();
    }
}
