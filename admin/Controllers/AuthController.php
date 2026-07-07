<?php

namespace Admin\Controllers;

use Config\Database;
use PDO;

class AuthController {
    /**
     * Handle admin login form rendering and validation
     */
    public function login() {
        if (isset($_SESSION['admin_logged_in'])) {
            header('Location: ' . ADMIN_URL . '/dashboard');
            exit();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($username && $password) {
                $db = Database::getConnection();
                $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_username'] = $user['username'];
                    header('Location: ' . ADMIN_URL . '/dashboard');
                    exit();
                } else {
                    $error = 'Invalid username or password.';
                }
            } else {
                $error = 'Please fill in all fields.';
            }
        }

        // Render login view directly (since it has no header/footer layout wrapper)
        require_once __DIR__ . '/../Views/login.php';
    }

    /**
     * Handle logging out and terminating session
     */
    public function logout() {
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        session_destroy();
        header('Location: ' . ADMIN_URL . '/login');
        exit();
    }
}
