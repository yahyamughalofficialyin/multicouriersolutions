<?php

namespace App\Controllers;

use App\Models\Faq;
use App\Models\Career;

class ResourcesController extends BaseController {
    /**
     * Render FAQs view loading questions from DB
     */
    public function faq() {
        $faqs = Faq::getAll();
        $this->render('faq', ['faqs' => $faqs]);
    }

    /**
     * Render Careers view loading active openings
     */
    public function careers() {
        $jobs = Career::getAllActive();
        $this->render('careers', ['jobs' => $jobs]);
    }

    /**
     * Process job application and resume file upload
     */
    public function apply() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $career_id = intval($_POST['career_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            
            // Check file upload
            if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['cv']['tmp_name'];
                $fileName = $_FILES['cv']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // Restrict to PDF only for security
                if ($fileExtension === 'pdf') {
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    
                    // Create directory if missing
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $newFileName = 'cv_' . time() . '_' . rand(1000, 9999) . '.pdf';
                    $dest_path = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        // Save to database
                        $result = Career::addApplication($career_id, $name, $email, 'public/uploads/' . $newFileName);
                        if ($result) {
                            echo json_encode(['status' => 'success', 'message' => 'Application submitted successfully.']);
                            exit();
                        }
                    }
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Only PDF resumes are accepted.']);
                    exit();
                }
            }
            echo json_encode(['status' => 'error', 'message' => 'Resume upload failed. Please try again.']);
            exit();
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
            exit();
        }
    }

    /**
     * Render Help Center page
     */
    public function help() {
        $this->render('help');
    }

    /**
     * Render Company Blog listing
     */
    public function blog() {
        $this->render('blog');
    }

    /**
     * Render Blog Detail page
     */
    public function blogDetail() {
        $this->render('blog-detail');
    }
}
