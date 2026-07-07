<?php

namespace App\Models;

use Config\Database;
use PDO;

class Faq {
    /**
     * Retrieve all FAQ records
     */
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM faqs ORDER BY category, id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Retrieve FAQs filtered by category tab keys
     */
    public static function getByCategory($category) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM faqs WHERE category = :category ORDER BY id DESC");
        $stmt->execute([':category' => $category]);
        return $stmt->fetchAll();
    }

    /**
     * Create new FAQ card
     */
    public static function create($data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO faqs (category, question, answer) VALUES (:category, :question, :answer)");
        return $stmt->execute([
            ':category' => $data['category'],
            ':question' => $data['question'],
            ':answer' => $data['answer']
        ]);
    }

    /**
     * Update FAQ details
     */
    public static function update($id, $data) {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE faqs SET category = :category, question = :question, answer = :answer WHERE id = :id");
        return $stmt->execute([
            ':category' => $data['category'],
            ':question' => $data['question'],
            ':answer' => $data['answer'],
            ':id' => $id
        ]);
    }

    /**
     * Delete FAQ card record
     */
    public static function delete($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM faqs WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
