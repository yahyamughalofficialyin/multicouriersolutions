<?php

namespace App\Models;

use Config\Database;
use PDO;

class Career {
    /**
     * Retrieve active job openings for frontend grid list
     */
    public static function getAllActive() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM careers WHERE is_active = 1 ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Get all jobs list for Admin
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM careers ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Create new career listing
     */
    public static function createJob($data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO careers (title, department, location, description, is_active) 
                             VALUES (:title, :department, :location, :description, :is_active)");
        return $stmt->execute([
            ':title' => $data['title'],
            ':department' => $data['department'],
            ':location' => $data['location'],
            ':description' => $data['description'],
            ':is_active' => $data['is_active'] ? 1 : 0
        ]);
    }

    /**
     * Update job details
     */
    public static function updateJob($id, $data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE careers SET 
            title = :title, department = :department, location = :location, description = :description, is_active = :is_active 
            WHERE id = :id");
        return $stmt->execute([
            ':title' => $data['title'],
            ':department' => $data['department'],
            ':location' => $data['location'],
            ':description' => $data['description'],
            ':is_active' => $data['is_active'] ? 1 : 0,
            ':id' => $id
        ]);
    }

    /**
     * Delete job post listing
     */
    public static function deleteJob($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM careers WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Register a new job application CV upload
     */
    public static function addApplication($career_id, $name, $email, $cv_path) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO applications (career_id, applicant_name, applicant_email, cv_path) 
                             VALUES (:career_id, :applicant_name, :applicant_email, :cv_path)");
        return $stmt->execute([
            ':career_id' => $career_id,
            ':applicant_name' => $name,
            ':applicant_email' => $email,
            ':cv_path' => $cv_path
        ]);
    }

    /**
     * Retrieve all CV applications for dashboard list
     */
    public static function getApplications() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT a.*, c.title AS job_title 
                             FROM applications a 
                             JOIN careers c ON a.career_id = c.id 
                             ORDER BY a.created_at DESC");
        return $stmt->fetchAll();
    }
}
