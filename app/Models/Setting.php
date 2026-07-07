<?php

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class Setting {
    /**
     * Retrieve global setting key value from the database
     */
    public static function get($setting_key, $default = '') {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = :setting_key LIMIT 1");
            $stmt->execute([':setting_key' => $setting_key]);
            $row = $stmt->fetch();
            return $row ? $row['setting_value'] : $default;
        } catch (PDOException $e) {
            return $default;
        }
    }

    /**
     * Get all settings values for settings panel
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM settings ORDER BY setting_key");
        return $stmt->fetchAll();
    }

    /**
     * Update global setting key
     */
    public static function update($setting_key, $value) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) 
                             VALUES (:setting_key, :setting_value)
                             ON DUPLICATE KEY UPDATE setting_value = :setting_value2");
        return $stmt->execute([
            ':setting_key' => $setting_key,
            ':setting_value' => $value,
            ':setting_value2' => $value
        ]);
    }
}
