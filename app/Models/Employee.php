<?php

namespace App\Models;

use Config\Database;
use PDO;

class Employee {
    /**
     * Retrieve all employees list for Admin panel
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM employees ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Create a new employee record
     */
    public static function create($data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO employees (name, email, phone, password_hash, role, location) 
                             VALUES (:name, :email, :phone, :password_hash, :role, :location)");
        
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':password_hash' => $password_hash,
            ':role' => $data['role'],
            ':location' => $data['location']
        ]);
    }

    /**
     * Get an employee record by ID
     */
    public static function getById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM employees WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update an employee record
     */
    public static function update($id, $data) {
        $db = Database::getConnection();
        
        if (!empty($data['password'])) {
            $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE employees SET name = :name, email = :email, phone = :phone, role = :role, location = :location, password_hash = :password_hash WHERE id = :id");
            return $stmt->execute([
                ':id' => $id,
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':role' => $data['role'],
                ':location' => $data['location'],
                ':password_hash' => $password_hash
            ]);
        } else {
            $stmt = $db->prepare("UPDATE employees SET name = :name, email = :email, phone = :phone, role = :role, location = :location WHERE id = :id");
            return $stmt->execute([
                ':id' => $id,
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':role' => $data['role'],
                ':location' => $data['location']
            ]);
        }
    }

    /**
     * Delete an employee record
     */
    public static function delete($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM employees WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
