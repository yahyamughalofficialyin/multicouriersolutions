<?php

namespace Admin\Controllers;

use Config\Database;
use App\Models\Shipment;
use App\Models\PageContent;
use App\Models\Setting;
use App\Models\Faq;
use App\Models\Career;
use App\Models\Employee;
use PDO;

class AdminController {
    /**
     * unified render helper for Admin views
     */
    protected function render($view, $data = []) {
        extract($data);
        
        $site_name = Setting::get('site_name', 'Multi Courier Solutions');
        $admin_username = $_SESSION['admin_username'] ?? 'Admin';
        
        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    /**
     * Dashboard Home view displaying statistics metrics
     */
    public function dashboard() {
        $db = Database::getConnection();
        
        // Count shipments by state
        $totalShipments = $db->query("SELECT COUNT(*) FROM shipments")->fetchColumn();
        $inTransit = $db->query("SELECT COUNT(*) FROM shipments WHERE current_status = 'in_transit'")->fetchColumn();
        $delivered = $db->query("SELECT COUNT(*) FROM shipments WHERE current_status = 'delivered'")->fetchColumn();
        $booked = $db->query("SELECT COUNT(*) FROM shipments WHERE current_status = 'booked'")->fetchColumn();
        $outForDelivery = $db->query("SELECT COUNT(*) FROM shipments WHERE current_status = 'out_for_delivery'")->fetchColumn();
        
        // Sum total logistics volume cost
        $totalVolume = $db->query("SELECT SUM(total_cost) FROM shipments")->fetchColumn() ?: 0;
        
        // Count total careers applications & support inquiries
        $totalApps = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
        $totalInquiries = $db->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
        
        // Get 5 recent shipments
        $recentShipments = $db->query("SELECT * FROM shipments ORDER BY created_at DESC LIMIT 5")->fetchAll();
        
        $this->render('dashboard', [
            'stats' => [
                'total' => $totalShipments,
                'in_transit' => $inTransit,
                'delivered' => $delivered,
                'booked' => $booked,
                'out_for_delivery' => $outForDelivery,
                'volume' => $totalVolume,
                'applications' => $totalApps,
                'inquiries' => $totalInquiries
            ],
            'recentShipments' => $recentShipments
        ]);
    }

    /**
     * Shipments List / Delete handler
     */
    public function shipments() {
        // Handle deletion
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            Shipment::delete($id);
            header('Location: ' . ADMIN_URL . '/shipments');
            exit();
        }
        
        $shipments = Shipment::getAll();
        $this->render('shipments', ['shipments' => $shipments]);
    }

    /**
     * Edit Shipment details + scan milestones checkpoints timeline updates
     */
    public function shipmentEdit() {
        $id = intval($_GET['id'] ?? 0);
        
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM shipments WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $shipment = $stmt->fetch();
        
        if (!$shipment) {
            header('Location: ' . ADMIN_URL . '/shipments');
            exit();
        }
        
        // Handle status update
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['update_status'])) {
                $status = trim($_POST['status'] ?? '');
                $location = trim($_POST['location'] ?? '');
                $description = trim($_POST['description'] ?? '');
                
                if ($status && $location && $description) {
                    Shipment::updateStatus($id, $status, $location, $description);
                    $_SESSION['flash_msg'] = 'Shipment status milestone added successfully.';
                }
            } elseif (isset($_POST['edit_details'])) {
                $data = [
                    'sender_name' => trim($_POST['sender_name'] ?? ''),
                    'sender_phone' => trim($_POST['sender_phone'] ?? ''),
                    'sender_address' => trim($_POST['sender_address'] ?? ''),
                    'receiver_name' => trim($_POST['receiver_name'] ?? ''),
                    'receiver_phone' => trim($_POST['receiver_phone'] ?? ''),
                    'receiver_address' => trim($_POST['receiver_address'] ?? '')
                ];
                Shipment::updateDetails($id, $data);
                $_SESSION['flash_msg'] = 'Shipment address details updated successfully.';
            }
            
            header('Location: ' . ADMIN_URL . '/shipment/edit?id=' . $id);
            exit();
        }
        
        $logs = Shipment::getLogs($id);
        
        $this->render('shipment-edit', [
            'shipment' => $shipment,
            'logs' => $logs
        ]);
    }

    /**
     * Page Text Content CMS Editor
     */
    public function content() {
        $contents = PageContent::getAll();
        $this->render('content', ['contents' => $contents]);
    }

    /**
     * Process CMS content key modification
     */
    public function contentUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $page_key = trim($_POST['page_key'] ?? '');
            $section_key = trim($_POST['section_key'] ?? '');
            $content_key = trim($_POST['content_key'] ?? '');
            $value = trim($_POST['content_value'] ?? '');
            
            if ($page_key && $section_key && $content_key) {
                PageContent::update($page_key, $section_key, $content_key, $value);
                $_SESSION['flash_msg'] = 'CMS Page copy key updated successfully.';
            }
        }
        header('Location: ' . ADMIN_URL . '/content');
        exit();
    }

    /**
     * FAQ listing & creation manager
     */
    public function faqs() {
        $db = Database::getConnection();
        
        // Handle Delete
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $db->prepare("DELETE FROM faqs WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $_SESSION['flash_msg'] = 'FAQ entry deleted.';
            header('Location: ' . ADMIN_URL . '/faqs');
            exit();
        }
        
        $faqs = Faq::getAll();
        $this->render('faqs', ['faqs' => $faqs]);
    }

    /**
     * Process FAQ Creation
     */
    public function faqCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $category = trim($_POST['category'] ?? '');
            $question = trim($_POST['question'] ?? '');
            $answer = trim($_POST['answer'] ?? '');
            
            if ($category && $question && $answer) {
                $db = Database::getConnection();
                $stmt = $db->prepare("INSERT INTO faqs (category, question, answer) VALUES (:category, :question, :answer)");
                $stmt->execute([
                    ':category' => $category,
                    ':question' => $question,
                    ':answer' => $answer
                ]);
                $_SESSION['flash_msg'] = 'New FAQ entry created successfully.';
            }
        }
        header('Location: ' . ADMIN_URL . '/faqs');
        exit();
    }

    /**
     * Careers job posts manager
     */
    public function careers() {
        // Handle Delete
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            Career::deleteJob($id);
            $_SESSION['flash_msg'] = 'Career opening removed.';
            header('Location: ' . ADMIN_URL . '/careers');
            exit();
        }
        
        $jobs = Career::getAll();
        $this->render('careers', ['jobs' => $jobs]);
    }

    /**
     * Process job opening creation
     */
    public function careerCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => trim($_POST['title'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            if ($data['title'] && $data['department'] && $data['location'] && $data['description']) {
                Career::createJob($data);
                $_SESSION['flash_msg'] = 'Job opening posted successfully.';
            }
        }
        header('Location: ' . ADMIN_URL . '/careers');
        exit();
    }

    /**
     * Review submitted CV applications
     */
    public function applications() {
        $applications = Career::getApplications();
        $this->render('applications', ['applications' => $applications]);
    }

    /**
     * Global Settings Panel Manager
     */
    public function settings() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST['setting'] as $key => $value) {
                Setting::update($key, trim($value));
            }
            $_SESSION['flash_msg'] = 'Global site settings updated successfully.';
            header('Location: ' . ADMIN_URL . '/settings');
            exit();
        }
        
        $settings = Setting::getAll();
        $this->render('settings', ['settings' => $settings]);
    }

    /**
     * Employees Directory & Manager
     */
    public function employees() {
        $employees = Employee::getAll();
        $this->render('employees', ['employees' => $employees]);
    }

    /**
     * Process employee registration creation
     */
    public function employeeCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'password' => trim($_POST['password'] ?? ''),
                'role' => trim($_POST['role'] ?? ''),
                'location' => trim($_POST['location'] ?? '')
            ];

            if ($data['name'] && $data['email'] && $data['phone'] && $data['password'] && $data['role'] && $data['location']) {
                try {
                    Employee::create($data);
                    $_SESSION['flash_msg'] = 'Employee added successfully.';
                } catch (\PDOException $e) {
                    if ($e->getCode() == 23000 || strpos($e->getMessage(), '1062') !== false) {
                        $_SESSION['flash_msg'] = 'Error: An employee with this email address is already registered.';
                    } else {
                        $_SESSION['flash_msg'] = 'Error: ' . $e->getMessage();
                    }
                }
            } else {
                $_SESSION['flash_msg'] = 'Error: Please fill in all required fields.';
            }
        }
        header('Location: ' . ADMIN_URL . '/employees');
        exit();
    }

    /**
     * Edit employee action handler
     */
    public function employeeEdit() {
        $id = intval($_GET['id'] ?? 0);
        $employee = Employee::getById($id);
        if (!$employee) {
            $_SESSION['flash_msg'] = 'Error: Employee record not found.';
            header('Location: ' . ADMIN_URL . '/employees');
            exit();
        }
        $this->render('employee-edit', ['employee' => $employee]);
    }

    /**
     * Update employee action handler
     */
    public function employeeUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'role' => trim($_POST['role'] ?? ''),
                'location' => trim($_POST['location'] ?? ''),
                'password' => trim($_POST['password'] ?? '') // Optional password update
            ];

            if ($id > 0 && $data['name'] && $data['email'] && $data['phone'] && $data['role'] && $data['location']) {
                try {
                    Employee::update($id, $data);
                    $_SESSION['flash_msg'] = 'Employee profile updated successfully.';
                } catch (\PDOException $e) {
                    if ($e->getCode() == 23000 || strpos($e->getMessage(), '1062') !== false) {
                        $_SESSION['flash_msg'] = 'Error: An employee with this email address is already registered.';
                    } else {
                        $_SESSION['flash_msg'] = 'Error: ' . $e->getMessage();
                    }
                }
            } else {
                $_SESSION['flash_msg'] = 'Error: Please fill in all required fields.';
            }
            header('Location: ' . ADMIN_URL . '/employee/edit?id=' . $id);
            exit();
        }
        header('Location: ' . ADMIN_URL . '/employees');
        exit();
    }

    /**
     * Delete employee action handler
     */
    public function employeeDelete() {
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            Employee::delete($id);
            $_SESSION['flash_msg'] = 'Employee removed successfully.';
        }
        header('Location: ' . ADMIN_URL . '/employees');
        exit();
    }
}
