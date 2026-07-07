<?php

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class Shipment {
    /**
     * Retrieve shipment by its tracking waybill ID
     */
    public static function getByTrackingId($tracking_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM shipments WHERE tracking_id = :tracking_id LIMIT 1");
        $stmt->execute([':tracking_id' => $tracking_id]);
        return $stmt->fetch();
    }

    /**
     * Retrieve status history log for timeline output
     */
    public static function getLogs($shipment_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM shipment_logs WHERE shipment_id = :shipment_id ORDER BY log_time DESC");
        $stmt->execute([':shipment_id' => $shipment_id]);
        return $stmt->fetchAll();
    }

    /**
     * Retrieve all shipments for dashboard lists
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM shipments ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Register a new package booking
     */
    public static function create($data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO shipments 
            (tracking_id, sender_name, sender_phone, sender_address, receiver_name, receiver_phone, receiver_address, weight, length, width, height, speed, insurance, base_cost, tax, total_cost, current_status, current_location) 
            VALUES (:tracking_id, :sender_name, :sender_phone, :sender_address, :receiver_name, :receiver_phone, :receiver_address, :weight, :length, :width, :height, :speed, :insurance, :base_cost, :tax, :total_cost, 'booked', :location)");
        
        $result = $stmt->execute([
            ':tracking_id' => $data['tracking_id'],
            ':sender_name' => $data['sender_name'],
            ':sender_phone' => $data['sender_phone'],
            ':sender_address' => $data['sender_address'],
            ':receiver_name' => $data['receiver_name'],
            ':receiver_phone' => $data['receiver_phone'],
            ':receiver_address' => $data['receiver_address'],
            ':weight' => $data['weight'],
            ':length' => $data['length'] ?? 0,
            ':width' => $data['width'] ?? 0,
            ':height' => $data['height'] ?? 0,
            ':speed' => $data['speed'],
            ':insurance' => $data['insurance'] ? 1 : 0,
            ':base_cost' => $data['base_cost'],
            ':tax' => $data['tax'],
            ':total_cost' => $data['total_cost'],
            ':location' => $data['current_location'] ?? 'Karachi Hub Office'
        ]);

        if ($result) {
            $shipment_id = $db->lastInsertId();
            // Create initial status log
            self::addLog($shipment_id, 'booked', $data['current_location'] ?? 'Karachi Hub Office', 'Shipment booked and airway bill generated.');
            return $shipment_id;
        }
        return false;
    }

    /**
     * Update current status and location + append log event
     */
    public static function updateStatus($id, $status, $location, $description) {
        $db = Database::getConnection();
        
        // 1. Update main record
        $stmt = $db->prepare("UPDATE shipments SET current_status = :status, current_location = :location WHERE id = :id");
        $result = $stmt->execute([
            ':status' => $status,
            ':location' => $location,
            ':id' => $id
        ]);

        if ($result) {
            // 2. Insert new history log entry
            return self::addLog($id, $status, $location, $description);
        }
        return false;
    }

    /**
     * Add tracking history checkpoint event
     */
    public static function addLog($shipment_id, $status, $location, $description) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO shipment_logs (shipment_id, status, location, description) VALUES (:shipment_id, :status, :location, :description)");
        return $stmt->execute([
            ':shipment_id' => $shipment_id,
            ':status' => $status,
            ':location' => $location,
            ':description' => $description
        ]);
    }

    /**
     * Update sender/receiver shipping address details
     */
    public static function updateDetails($id, $data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE shipments SET 
            sender_name = :sender_name, sender_phone = :sender_phone, sender_address = :sender_address,
            receiver_name = :receiver_name, receiver_phone = :receiver_phone, receiver_address = :receiver_address
            WHERE id = :id");
        return $stmt->execute([
            ':sender_name' => $data['sender_name'],
            ':sender_phone' => $data['sender_phone'],
            ':sender_address' => $data['sender_address'],
            ':receiver_name' => $data['receiver_name'],
            ':receiver_phone' => $data['receiver_phone'],
            ':receiver_address' => $data['receiver_address'],
            ':id' => $id
        ]);
    }

    /**
     * Delete shipment waybill record
     */
    public static function delete($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM shipments WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
