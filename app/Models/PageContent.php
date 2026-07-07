<?php

namespace App\Models;

use Config\Database;
use PDO;
use PDOException;

class PageContent {
    /**
     * Retrieve dynamic page text from page_contents table
     */
    public static function get($page_key, $section_key, $content_key, $default = '') {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT content_value FROM page_contents WHERE page_key = :page_key AND section_key = :section_key AND content_key = :content_key LIMIT 1");
            $stmt->execute([
                ':page_key' => $page_key,
                ':section_key' => $section_key,
                ':content_key' => $content_key
            ]);
            $row = $stmt->fetch();
            return $row ? $row['content_value'] : $default;
        } catch (PDOException $e) {
            return $default;
        }
    }

    /**
     * Get all content keys for the CMS editor
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM page_contents ORDER BY page_key, section_key");
        return $stmt->fetchAll();
    }

    /**
     * Update page content text
     */
    public static function update($page_key, $section_key, $content_key, $value) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO page_contents (page_key, section_key, content_key, content_value) 
                             VALUES (:page_key, :section_key, :content_key, :content_value)
                             ON DUPLICATE KEY UPDATE content_value = :content_value2");
        return $stmt->execute([
            ':page_key' => $page_key,
            ':section_key' => $section_key,
            ':content_key' => $content_key,
            ':content_value' => $value,
            ':content_value2' => $value
        ]);
    }
}
