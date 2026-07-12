<?php

namespace Operation\Controllers;

use Config\Database;
use App\Models\Setting;
use PDO;

class OperationPanelController {
    /**
     * Unified render helper for Operation Panel views
     */
    protected function render($view, $data = []) {
        extract($data);
        
        $site_name = Setting::get('site_name', 'Multi Courier Solutions');
        $employee_name = $_SESSION['operation_employee_name'] ?? 'Operations Manager';
        
        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }

    /**
     * Needs to Pickup page
     */
    public function pickupList() {
        $db = Database::getConnection();
        
        // 1. Fetch bookings whose status is 'underoperation' and do not have a rider manifest assigned
        $stmt = $db->query("
            SELECT s.*, e.name AS booked_by_employee_name, e.location AS employee_location
            FROM shipments s
            LEFT JOIN employees e ON s.booked_by_employee_id = e.id
            WHERE s.current_status = 'underoperation' AND s.rider_manifest_no IS NULL
            ORDER BY s.id DESC
        ");
        $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 2. Fetch all riders
        $stmt_riders = $db->query("SELECT id, name, phone FROM employees WHERE role = 'Rider' ORDER BY name ASC");
        $riders = $stmt_riders->fetchAll(PDO::FETCH_ASSOC);
        
        // 3. Fetch active rider manifests (pickup manifests)
        $stmt_rm = $db->query("
            SELECT rm.*, r.name AS rider_name, e.name AS assigner_name,
                   (SELECT COUNT(*) FROM shipments WHERE rider_manifest_no = rm.rider_manifest_no) AS parcel_count
            FROM rider_manifests rm
            JOIN employees r ON rm.rider_id = r.id
            JOIN employees e ON rm.assigned_by = e.id
            WHERE rm.operation_type = 'pickup'
            ORDER BY rm.id DESC
        ");
        $manifests = $stmt_rm->fetchAll(PDO::FETCH_ASSOC);

        // If manifest details requested
        $selectedManifest = null;
        $manifestShipments = [];
        if (isset($_GET['rm_no'])) {
            $rm_no = trim($_GET['rm_no']);
            $stmt_m = $db->prepare("
                SELECT rm.*, r.name AS rider_name, r.phone AS rider_phone
                FROM rider_manifests rm
                JOIN employees r ON rm.rider_id = r.id
                WHERE rm.rider_manifest_no = :rm_no LIMIT 1
            ");
            $stmt_m->execute([':rm_no' => $rm_no]);
            $selectedManifest = $stmt_m->fetch(PDO::FETCH_ASSOC);
            
            if ($selectedManifest) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE rider_manifest_no = :rm_no");
                $stmt_s->execute([':rm_no' => $rm_no]);
                $manifestShipments = $stmt_s->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $this->render('pickup', [
            'shipments' => $shipments,
            'riders' => $riders,
            'manifests' => $manifests,
            'selectedManifest' => $selectedManifest,
            'manifestShipments' => $manifestShipments
        ]);
    }

    /**
     * Create new Rider Manifest for Pickup operation
     */
    public function pickupCreateManifest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . OPERATION_URL . '/pickup');
            exit();
        }

        $shipment_ids = $_POST['shipment_ids'] ?? [];
        $rider_id = intval($_POST['rider_id'] ?? 0);

        if (empty($shipment_ids) || !$rider_id) {
            $_SESSION['flash_msg'] = "Error: Please select at least one booking and assign a Rider.";
            header('Location: ' . OPERATION_URL . '/pickup');
            exit();
        }

        $db = Database::getConnection();

        // Verify rider exists
        $stmt_r = $db->prepare("SELECT name FROM employees WHERE id = :id AND role = 'Rider' LIMIT 1");
        $stmt_r->execute([':id' => $rider_id]);
        $rider_name = $stmt_r->fetchColumn();

        if (!$rider_name) {
            $_SESSION['flash_msg'] = "Error: Selected Rider is invalid.";
            header('Location: ' . OPERATION_URL . '/pickup');
            exit();
        }

        // Sanitize shipment IDs
        $shipment_ids = array_map('intval', $shipment_ids);
        $placeholders = implode(',', array_fill(0, count($shipment_ids), '?'));

        // Verify selected shipments are valid for pickup manifest
        $stmt_verify = $db->prepare("SELECT id, tracking_id FROM shipments WHERE id IN ($placeholders) AND current_status = 'underoperation' AND rider_manifest_no IS NULL");
        $stmt_verify->execute($shipment_ids);
        $validShipmentIds = $stmt_verify->fetchAll(PDO::FETCH_COLUMN);

        if (empty($validShipmentIds)) {
            $_SESSION['flash_msg'] = "Error: None of the selected bookings are valid for pickup manifest assignment.";
            header('Location: ' . OPERATION_URL . '/pickup');
            exit();
        }

        // Generate unique Rider Manifest code
        $rider_manifest_no = sprintf("RM-%06d", rand(100000, 999999));

        $db->beginTransaction();
        try {
            // 1. Insert into rider_manifests
            $stmt = $db->prepare("INSERT INTO rider_manifests (rider_manifest_no, rider_id, operation_type, assigned_by, status) VALUES (:rm_no, :rider_id, 'pickup', :assigned_by, 'assigned')");
            $stmt->execute([
                ':rm_no' => $rider_manifest_no,
                ':rider_id' => $rider_id,
                ':assigned_by' => $_SESSION['operation_employee_id']
            ]);

            // 2. Update shipments to associate manifest
            $validPlaceholders = implode(',', array_fill(0, count($validShipmentIds), '?'));
            $stmt_update = $db->prepare("UPDATE shipments SET rider_manifest_no = ? WHERE id IN ($validPlaceholders)");
            $stmt_update->execute(array_merge([$rider_manifest_no], $validShipmentIds));

            // 3. Add timeline checkpoint logs
            foreach ($validShipmentIds as $shipment_id) {
                $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'underoperation', 'Operations Terminal', ?)");
                $stmt_log->execute([
                    $shipment_id,
                    "Assigned to Rider " . $rider_name . " for pickup. Rider Manifest: " . $rider_manifest_no . " generated."
                ]);
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Rider Manifest " . $rider_manifest_no . " generated and assigned to " . $rider_name . " successfully!";
            header('Location: ' . OPERATION_URL . '/pickup?rm_no=' . $rider_manifest_no);
            exit();
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error generating pickup rider manifest: " . $e->getMessage();
            header('Location: ' . OPERATION_URL . '/pickup');
            exit();
        }
    }

    /**
     * Needs to Deliver page
     */
    public function deliverList() {
        $db = Database::getConnection();
        
        // 1. Fetch bookings whose status is 'picked_up' and do not have a rider manifest assigned
        $stmt = $db->query("SELECT * FROM shipments WHERE current_status = 'picked_up' AND rider_manifest_no IS NULL ORDER BY id DESC");
        $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 2. Fetch all riders
        $stmt_riders = $db->query("SELECT id, name, phone FROM employees WHERE role = 'Rider' ORDER BY name ASC");
        $riders = $stmt_riders->fetchAll(PDO::FETCH_ASSOC);
        
        // 3. Fetch active rider manifests (delivery manifests)
        $stmt_rm = $db->query("
            SELECT rm.*, r.name AS rider_name, e.name AS assigner_name,
                   (SELECT COUNT(*) FROM shipments WHERE rider_manifest_no = rm.rider_manifest_no) AS parcel_count
            FROM rider_manifests rm
            JOIN employees r ON rm.rider_id = r.id
            JOIN employees e ON rm.assigned_by = e.id
            WHERE rm.operation_type = 'deliver'
            ORDER BY rm.id DESC
        ");
        $manifests = $stmt_rm->fetchAll(PDO::FETCH_ASSOC);

        // If manifest details requested
        $selectedManifest = null;
        $manifestShipments = [];
        if (isset($_GET['rm_no'])) {
            $rm_no = trim($_GET['rm_no']);
            $stmt_m = $db->prepare("
                SELECT rm.*, r.name AS rider_name, r.phone AS rider_phone
                FROM rider_manifests rm
                JOIN employees r ON rm.rider_id = r.id
                WHERE rm.rider_manifest_no = :rm_no LIMIT 1
            ");
            $stmt_m->execute([':rm_no' => $rm_no]);
            $selectedManifest = $stmt_m->fetch(PDO::FETCH_ASSOC);
            
            if ($selectedManifest) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE rider_manifest_no = :rm_no");
                $stmt_s->execute([':rm_no' => $rm_no]);
                $manifestShipments = $stmt_s->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $this->render('deliver', [
            'shipments' => $shipments,
            'riders' => $riders,
            'manifests' => $manifests,
            'selectedManifest' => $selectedManifest,
            'manifestShipments' => $manifestShipments
        ]);
    }

    /**
     * Create new Rider Manifest for Delivery operation
     */
    public function deliverCreateManifest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . OPERATION_URL . '/deliver');
            exit();
        }

        $shipment_ids = $_POST['shipment_ids'] ?? [];
        $rider_id = intval($_POST['rider_id'] ?? 0);

        if (empty($shipment_ids) || !$rider_id) {
            $_SESSION['flash_msg'] = "Error: Please select at least one booking and assign a Rider.";
            header('Location: ' . OPERATION_URL . '/deliver');
            exit();
        }

        $db = Database::getConnection();

        // Verify rider exists
        $stmt_r = $db->prepare("SELECT name FROM employees WHERE id = :id AND role = 'Rider' LIMIT 1");
        $stmt_r->execute([':id' => $rider_id]);
        $rider_name = $stmt_r->fetchColumn();

        if (!$rider_name) {
            $_SESSION['flash_msg'] = "Error: Selected Rider is invalid.";
            header('Location: ' . OPERATION_URL . '/deliver');
            exit();
        }

        // Sanitize shipment IDs
        $shipment_ids = array_map('intval', $shipment_ids);
        $placeholders = implode(',', array_fill(0, count($shipment_ids), '?'));

        // Verify selected shipments are valid for delivery manifest
        $stmt_verify = $db->prepare("SELECT id, tracking_id FROM shipments WHERE id IN ($placeholders) AND current_status = 'picked_up' AND rider_manifest_no IS NULL");
        $stmt_verify->execute($shipment_ids);
        $validShipmentIds = $stmt_verify->fetchAll(PDO::FETCH_COLUMN);

        if (empty($validShipmentIds)) {
            $_SESSION['flash_msg'] = "Error: None of the selected bookings are valid for delivery manifest assignment.";
            header('Location: ' . OPERATION_URL . '/deliver');
            exit();
        }

        // Generate unique Rider Manifest code
        $rider_manifest_no = sprintf("RM-%06d", rand(100000, 999999));

        $db->beginTransaction();
        try {
            // 1. Insert into rider_manifests
            $stmt = $db->prepare("INSERT INTO rider_manifests (rider_manifest_no, rider_id, operation_type, assigned_by, status) VALUES (:rm_no, :rider_id, 'deliver', :assigned_by, 'assigned')");
            $stmt->execute([
                ':rm_no' => $rider_manifest_no,
                ':rider_id' => $rider_id,
                ':assigned_by' => $_SESSION['operation_employee_id']
            ]);

            // 2. Update shipments to associate manifest
            $validPlaceholders = implode(',', array_fill(0, count($validShipmentIds), '?'));
            $stmt_update = $db->prepare("UPDATE shipments SET rider_manifest_no = ? WHERE id IN ($validPlaceholders)");
            $stmt_update->execute(array_merge([$rider_manifest_no], $validShipmentIds));

            // 3. Add timeline checkpoint logs
            foreach ($validShipmentIds as $shipment_id) {
                $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'picked_up', 'Operations Terminal', ?)");
                $stmt_log->execute([
                    $shipment_id,
                    "Assigned to Rider " . $rider_name . " for delivery. Rider Manifest: " . $rider_manifest_no . " generated."
                ]);
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Rider Manifest " . $rider_manifest_no . " generated and assigned to " . $rider_name . " successfully!";
            header('Location: ' . OPERATION_URL . '/deliver?rm_no=' . $rider_manifest_no);
            exit();
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error generating delivery rider manifest: " . $e->getMessage();
            header('Location: ' . OPERATION_URL . '/deliver');
            exit();
        }
    }

    /**
     * General manifests list (booking manifestations whose status is 'underoperation')
     */
    public function manifestsList() {
        $db = Database::getConnection();
        
        // Fetch manifests generated by booking panel that are 'underoperation'
        $stmt = $db->query("
            SELECT m.*, e.name AS employee_name 
            FROM manifests m 
            JOIN employees e ON m.generated_by = e.id 
            WHERE m.status = 'underoperation'
            ORDER BY m.created_at DESC
        ");
        $manifests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // If manifest details requested
        $selectedManifest = null;
        $manifestShipments = [];
        if (isset($_GET['no'])) {
            $manifest_no = trim($_GET['no']);
            $stmt_m = $db->prepare("SELECT * FROM manifests WHERE manifest_no = :no AND status = 'underoperation' LIMIT 1");
            $stmt_m->execute([':no' => $manifest_no]);
            $selectedManifest = $stmt_m->fetch(PDO::FETCH_ASSOC);
            
            if ($selectedManifest) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE manifest_no = :no");
                $stmt_s->execute([':no' => $manifest_no]);
                $manifestShipments = $stmt_s->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $this->render('manifests', [
            'manifests' => $manifests,
            'selectedManifest' => $selectedManifest,
            'manifestShipments' => $manifestShipments
        ]);
    }

    /**
     * Mark manifest as arrived at origin warehouse
     */
    public function arriveManifest() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . OPERATION_URL . '/manifests');
            exit();
        }

        $manifest_no = trim($_POST['manifest_no'] ?? '');
        if (empty($manifest_no)) {
            $_SESSION['flash_msg'] = "Error: Manifest Number is missing.";
            header('Location: ' . OPERATION_URL . '/manifests');
            exit();
        }

        $db = Database::getConnection();
        
        $stmt_m = $db->prepare("SELECT id FROM manifests WHERE manifest_no = :no AND status = 'underoperation' LIMIT 1");
        $stmt_m->execute([':no' => $manifest_no]);
        if (!$stmt_m->fetchColumn()) {
            $_SESSION['flash_msg'] = "Error: Manifest not found or already processed.";
            header('Location: ' . OPERATION_URL . '/manifests');
            exit();
        }

        $db->beginTransaction();
        try {
            $stmt_u = $db->prepare("UPDATE manifests SET status = 'arrived_at_origin' WHERE manifest_no = :no");
            $stmt_u->execute([':no' => $manifest_no]);

            $stmt_shipments = $db->prepare("SELECT id FROM shipments WHERE manifest_no = :no");
            $stmt_shipments->execute([':no' => $manifest_no]);
            $shipmentIds = $stmt_shipments->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($shipmentIds)) {
                $placeholders = implode(',', array_fill(0, count($shipmentIds), '?'));
                $stmt_us = $db->prepare("UPDATE shipments SET current_status = 'arrived_at_origin' WHERE id IN ($placeholders)");
                $stmt_us->execute($shipmentIds);

                foreach ($shipmentIds as $shipment_id) {
                    $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'arrived_at_origin', 'Origin Warehouse', 'ARRIVED IN ORIGIN')");
                    $stmt_log->execute([$shipment_id]);
                }
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Manifest " . $manifest_no . " marked as Arrived at Origin successfully!";
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error marking manifest as arrived: " . $e->getMessage();
        }
        
        header('Location: ' . OPERATION_URL . '/manifests');
        exit();
    }

    /**
     * Arrived in Origin shipments page
     */
    public function arrivedList() {
        $db = Database::getConnection();
        
        // Fetch bookings whose status is 'arrived_at_origin' and do not have an operation manifest assigned
        $stmt = $db->query("SELECT * FROM shipments WHERE current_status = 'arrived_at_origin' AND operation_manifest_no IS NULL ORDER BY id DESC");
        $shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Fetch all riders
        $stmt_riders = $db->query("SELECT id, name FROM employees WHERE role = 'Rider' ORDER BY name ASC");
        $riders = $stmt_riders->fetchAll(PDO::FETCH_ASSOC);
        
        $this->render('arrived', [
            'shipments' => $shipments,
            'riders' => $riders
        ]);
    }

    /**
     * Group arrived shipments into a new manifest (Direct Rider or Transit/Courier)
     */
    public function remanifestCreate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }

        $shipment_ids = $_POST['shipment_ids'] ?? [];
        $assignment_type = trim($_POST['assignment_type'] ?? '');
        
        if (empty($shipment_ids) || !in_array($assignment_type, ['rider', 'transit'])) {
            $_SESSION['flash_msg'] = "Error: Please select at least one shipment and choose an assignment type.";
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }

        $db = Database::getConnection();

        // 1. Fetch shipments and verify their eligibility
        $shipment_ids = array_map('intval', $shipment_ids);
        $placeholders = implode(',', array_fill(0, count($shipment_ids), '?'));
        $stmt_verify = $db->prepare("SELECT * FROM shipments WHERE id IN ($placeholders) AND current_status = 'arrived_at_origin' AND operation_manifest_no IS NULL");
        $stmt_verify->execute($shipment_ids);
        $validShipments = $stmt_verify->fetchAll(PDO::FETCH_ASSOC);

        if (empty($validShipments)) {
            $_SESSION['flash_msg'] = "Error: None of the selected bookings are valid for assignment.";
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }

        // Verify same city / different city rule
        $isSameCity = true;
        foreach ($validShipments as $s) {
            $origin = strtoupper(trim($s['origin']));
            $dest = strtoupper(trim($s['destination']));
            if ($origin !== $dest) {
                $isSameCity = false;
            }
        }

        if ($assignment_type === 'rider' && !$isSameCity) {
            $_SESSION['flash_msg'] = "Error: Cannot assign inter-city shipments (different origin and destination) directly to a Rider. Please use Transit / Courier assignment.";
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }

        if ($assignment_type === 'transit' && $isSameCity) {
            $_SESSION['flash_msg'] = "Error: Cannot assign local shipments (same origin and destination) to Transit. Please use Direct Rider assignment.";
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }

        $assigned_to = '';
        if ($assignment_type === 'rider') {
            $rider_id = intval($_POST['rider_id'] ?? 0);
            $stmt_r = $db->prepare("SELECT name FROM employees WHERE id = :id AND role = 'Rider' LIMIT 1");
            $stmt_r->execute([':id' => $rider_id]);
            $assigned_to = $stmt_r->fetchColumn();
            
            if (!$assigned_to) {
                $_SESSION['flash_msg'] = "Error: Selected Rider is invalid.";
                header('Location: ' . OPERATION_URL . '/arrived');
                exit();
            }
        } else {
            $assigned_to = trim($_POST['transit_courier'] ?? '');
            if ($assigned_to === '') {
                $_SESSION['flash_msg'] = "Error: Please specify Transit / Courier System name.";
                header('Location: ' . OPERATION_URL . '/arrived');
                exit();
            }
        }

        $manifest_no = sprintf("OM-%06d", rand(100000, 999999));

        $db->beginTransaction();
        try {
            // 2. Insert into operation_manifests
            $stmt_om = $db->prepare("INSERT INTO operation_manifests (manifest_no, type, assigned_to, status) VALUES (:no, :type, :to, 'pending')");
            $stmt_om->execute([
                ':no' => $manifest_no,
                ':type' => $assignment_type,
                ':to' => strtoupper($assigned_to)
            ]);

            // 3. Update shipments and append timeline logs
            $validIds = array_column($validShipments, 'id');
            $validPlaceholders = implode(',', array_fill(0, count($validIds), '?'));
            
            if ($assignment_type === 'rider') {
                // Same city direct rider
                $stmt_up = $db->prepare("UPDATE shipments SET current_status = 'out_for_delivery', operation_manifest_no = ? WHERE id IN ($validPlaceholders)");
                $stmt_up->execute(array_merge([$manifest_no], $validIds));

                foreach ($validShipments as $s) {
                    $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'out_for_delivery', ?, ?)");
                    $stmt_log->execute([
                        $s['id'],
                        strtoupper($s['origin']),
                        "OUT FOR DELIVERY VIA RIDER " . strtoupper($assigned_to) . ". MANIFEST: " . $manifest_no
                    ]);
                }
            } else {
                // Different city Transit
                $stmt_up = $db->prepare("UPDATE shipments SET current_status = 'in_transit', operation_manifest_no = ? WHERE id IN ($validPlaceholders)");
                $stmt_up->execute(array_merge([$manifest_no], $validIds));

                foreach ($validShipments as $s) {
                    $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'in_transit', ?, ?)");
                    $stmt_log->execute([
                        $s['id'],
                        strtoupper($s['origin']),
                        "DISPATCHED VIA COURIER/TRANSIT " . strtoupper($assigned_to) . ". MANIFEST: " . $manifest_no
                    ]);
                }

                // 4. Save transit routes if transit
                $route_cities = $_POST['route_cities'] ?? [];
                $order = 1;
                foreach ($route_cities as $city) {
                    $city = strtoupper(trim($city));
                    if ($city !== '') {
                        $stmt_route = $db->prepare("INSERT INTO transit_routes (manifest_no, city_name, route_order, status) VALUES (:no, :city, :order, 'pending')");
                        $stmt_route->execute([
                            ':no' => $manifest_no,
                            ':city' => $city,
                            ':order' => $order++
                        ]);
                    }
                }
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Operation Manifest " . $manifest_no . " generated successfully!";
            header('Location: ' . OPERATION_URL . '/operation_manifests?no=' . $manifest_no);
            exit();
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error generating operation manifest: " . $e->getMessage();
            header('Location: ' . OPERATION_URL . '/arrived');
            exit();
        }
    }

    /**
     * List operation manifests
     */
    public function operationManifestsList() {
        $db = Database::getConnection();
        
        $stmt = $db->query("SELECT * FROM operation_manifests ORDER BY id DESC");
        $manifests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $selectedManifest = null;
        $manifestShipments = [];
        $transitRoutes = [];
        
        if (isset($_GET['no'])) {
            $manifest_no = trim($_GET['no']);
            $stmt_m = $db->prepare("SELECT * FROM operation_manifests WHERE manifest_no = :no LIMIT 1");
            $stmt_m->execute([':no' => $manifest_no]);
            $selectedManifest = $stmt_m->fetch(PDO::FETCH_ASSOC);
            
            if ($selectedManifest) {
                $stmt_s = $db->prepare("SELECT * FROM shipments WHERE operation_manifest_no = :no");
                $stmt_s->execute([':no' => $manifest_no]);
                $manifestShipments = $stmt_s->fetchAll(PDO::FETCH_ASSOC);
                
                $stmt_r = $db->prepare("SELECT * FROM transit_routes WHERE manifest_no = :no ORDER BY route_order ASC");
                $stmt_r->execute([':no' => $manifest_no]);
                $transitRoutes = $stmt_r->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $this->render('operation_manifests', [
            'manifests' => $manifests,
            'selectedManifest' => $selectedManifest,
            'manifestShipments' => $manifestShipments,
            'transitRoutes' => $transitRoutes
        ]);
    }

    /**
     * Save dynamic transit route updates (rename, delete, add stops)
     */
    public function saveRoutes() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . OPERATION_URL . '/operation_manifests');
            exit();
        }

        $manifest_no = trim($_POST['manifest_no'] ?? '');
        if (empty($manifest_no)) {
            $_SESSION['flash_msg'] = "Error: Manifest Number is missing.";
            header('Location: ' . OPERATION_URL . '/operation_manifests');
            exit();
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            // 1. Process Deletions
            if (isset($_POST['delete_ids']) && is_array($_POST['delete_ids'])) {
                foreach ($_POST['delete_ids'] as $id) {
                    $stmt = $db->prepare("DELETE FROM transit_routes WHERE id = :id AND status = 'pending' AND manifest_no = :no");
                    $stmt->execute([':id' => intval($id), ':no' => $manifest_no]);
                }
            }

            // 2. Process Renames (Updates)
            if (isset($_POST['rename_cities']) && is_array($_POST['rename_cities'])) {
                foreach ($_POST['rename_cities'] as $id => $name) {
                    $name = strtoupper(trim($name));
                    if ($name !== '') {
                        $stmt = $db->prepare("UPDATE transit_routes SET city_name = :name WHERE id = :id AND status = 'pending' AND manifest_no = :no");
                        $stmt->execute([':id' => intval($id), ':name' => $name, ':no' => $manifest_no]);
                    }
                }
            }

            // 3. Process New Stop Addition
            $new_city = strtoupper(trim($_POST['new_city'] ?? ''));
            if ($new_city !== '') {
                $stmt_order = $db->prepare("SELECT MAX(route_order) FROM transit_routes WHERE manifest_no = :no");
                $stmt_order->execute([':no' => $manifest_no]);
                $max_order = intval($stmt_order->fetchColumn()) ?: 0;

                $stmt_add = $db->prepare("INSERT INTO transit_routes (manifest_no, city_name, route_order, status) VALUES (:no, :city, :order, 'pending')");
                $stmt_add->execute([
                    ':no' => $manifest_no,
                    ':city' => $new_city,
                    ':order' => $max_order + 1
                ]);
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Transit route options saved successfully.";
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error updating routes: " . $e->getMessage();
        }

        header('Location: ' . OPERATION_URL . '/operation_manifests?no=' . urlencode($manifest_no));
        exit();
    }

    /**
     * Mark a transit point as reached, updating shipments current location
     */
    public function reachTransitRoute() {
        $route_id = intval($_GET['id'] ?? 0);
        $manifest_no = trim($_GET['no'] ?? '');

        if (!$route_id || !$manifest_no) {
            $_SESSION['flash_msg'] = "Error: Invalid parameters.";
            header('Location: ' . OPERATION_URL . '/operation_manifests');
            exit();
        }

        $db = Database::getConnection();
        
        $stmt = $db->prepare("SELECT * FROM transit_routes WHERE id = :id AND status = 'pending' AND manifest_no = :no LIMIT 1");
        $stmt->execute([':id' => $route_id, ':no' => $manifest_no]);
        $route = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$route) {
            $_SESSION['flash_msg'] = "Error: Transit stop not found or already reached.";
            header('Location: ' . OPERATION_URL . '/operation_manifests?no=' . urlencode($manifest_no));
            exit();
        }

        $db->beginTransaction();
        try {
            // 1. Mark stop as reached
            $stmt_u = $db->prepare("UPDATE transit_routes SET status = 'reached', reached_at = NOW() WHERE id = :id");
            $stmt_u->execute([':id' => $route_id]);

            // 2. Count remaining pending stops
            $stmt_last = $db->prepare("SELECT COUNT(*) FROM transit_routes WHERE manifest_no = :no AND status = 'pending'");
            $stmt_last->execute([':no' => $manifest_no]);
            $remaining = intval($stmt_last->fetchColumn());

            $cityName = strtoupper($route['city_name']);

            // 3. Fetch manifest shipments
            $stmt_shipments = $db->prepare("SELECT id FROM shipments WHERE operation_manifest_no = :no");
            $stmt_shipments->execute([':no' => $manifest_no]);
            $shipmentIds = $stmt_shipments->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($shipmentIds)) {
                $placeholders = implode(',', array_fill(0, count($shipmentIds), '?'));
                
                if ($remaining === 0) {
                    // Update manifest overall status
                    $stmt_om_u = $db->prepare("UPDATE operation_manifests SET status = 'delivered' WHERE manifest_no = :no");
                    $stmt_om_u->execute([':no' => $manifest_no]);

                    // Final destination reached -> mark all shipments as delivered
                    $stmt_us = $db->prepare("UPDATE shipments SET current_status = 'delivered', current_location = ? WHERE id IN ($placeholders)");
                    $stmt_us->execute(array_merge([$cityName], $shipmentIds));

                    foreach ($shipmentIds as $shipment_id) {
                        $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'delivered', ?, ?)");
                        $stmt_log->execute([
                            $shipment_id,
                            $cityName,
                            "AT " . $cityName . " (DELIVERED / FINAL DESTINATION)"
                        ]);
                    }
                } else {
                    // Mid stop reached -> update current location only
                    $stmt_us = $db->prepare("UPDATE shipments SET current_location = ? WHERE id IN ($placeholders)");
                    $stmt_us->execute(array_merge([$cityName], $shipmentIds));

                    foreach ($shipmentIds as $shipment_id) {
                        $stmt_log = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (?, 'in_transit', ?, ?)");
                        $stmt_log->execute([
                            $shipment_id,
                            $cityName,
                            "AT " . $cityName
                        ]);
                    }
                }
            }

            $db->commit();
            $_SESSION['flash_msg'] = "Transit stop " . $cityName . " reached successfully!";
        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash_msg'] = "Error marking transit stop: " . $e->getMessage();
        }

        header('Location: ' . OPERATION_URL . '/operation_manifests?no=' . urlencode($manifest_no));
        exit();
    }
}

