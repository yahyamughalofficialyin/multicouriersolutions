<?php

namespace App\Controllers;

use Config\Database;
use PDO;

class ContactController extends BaseController {
    /**
     * Render support contact page
     */
    public function index() {
        $this->render('contact');
    }

    /**
     * Process contact form submission via AJAX
     */
    public function submit() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($name && $email && $message) {
                $db = Database::getConnection();
                $stmt = $db->prepare("INSERT INTO inquiries (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
                $result = $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':subject' => $subject,
                    ':message' => $message
                ]);

                if ($result) {
                    echo json_encode(['status' => 'success', 'message' => 'Your inquiry has been received.']);
                    exit();
                }
            }
            echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
            exit();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
            exit();
        }
    }
}
