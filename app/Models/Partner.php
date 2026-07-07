<?php

namespace App\Models;

use Config\Database;
use PDO;

class Partner {
    /**
     * Retrieve active partners for rate comparisons
     */
    public static function getAllActive() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM partners WHERE is_active = 1 ORDER BY base_multiplier ASC");
        return $stmt->fetchAll();
    }

    /**
     * Get all partners for Admin lists
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM partners ORDER BY id");
        return $stmt->fetchAll();
    }

    /**
     * Update pricing settings of partners
     */
    public static function updateSettings($id, $data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE partners SET 
            base_multiplier = :base_multiplier, 
            speed_desc = :speed_desc,
            rating = :rating,
            specialties = :specialties,
            is_active = :is_active 
            WHERE id = :id");
        return $stmt->execute([
            ':base_multiplier' => $data['base_multiplier'],
            ':speed_desc' => $data['speed_desc'],
            ':rating' => $data['rating'],
            ':specialties' => $data['specialties'],
            ':is_active' => $data['is_active'] ? 1 : 0,
            ':id' => $id
        ]);
    }
}
