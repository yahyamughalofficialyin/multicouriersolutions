<?php

namespace Booking\Controllers;

use Config\Database;
use PDO;

class BookingAuthController {
    /**
     * Handle booking staff login form rendering and validation
     */
    public function login() {
        if (isset($_SESSION['booking_logged_in'])) {
            header('Location: ' . BOOKING_URL . '/dashboard');
            exit();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($email && $password) {
                $db = Database::getConnection();
                $stmt = $db->prepare("SELECT * FROM employees WHERE email = :email AND role = 'Booking' LIMIT 1");
                $stmt->execute([':email' => $email]);
                $employee = $stmt->fetch();

                if ($employee && password_verify($password, $employee['password_hash'])) {
                    $_SESSION['booking_logged_in'] = true;
                    $_SESSION['booking_employee_id'] = $employee['id'];
                    $_SESSION['booking_employee_name'] = $employee['name'];
                    $_SESSION['booking_employee_email'] = $employee['email'];
                    
                    header('Location: ' . BOOKING_URL . '/dashboard');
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
        unset($_SESSION['booking_logged_in']);
        unset($_SESSION['booking_employee_id']);
        unset($_SESSION['booking_employee_name']);
        unset($_SESSION['booking_employee_email']);
        session_destroy();
        header('Location: ' . BOOKING_URL . '/login');
        exit();
    }
}
