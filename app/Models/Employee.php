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
        $stmt = $db->prepare("INSERT INTO employees (name, email, phone, password_hash, role) 
                             VALUES (:name, :email, :phone, :password_hash, :role)");
        
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':password_hash' => $password_hash,
            ':role' => $data['role']
        ]);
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
