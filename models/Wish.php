<?php
/**
 * Wish Model (Wish Wall Community)
 * HMJTKINFO
 */

class Wish {
    private $db;
    private $table = 'wishes';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($limit = 12) {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, message, color, created_at) VALUES (?, ?, ?, NOW())");
        $color = $data['color'] ?? 'yellow';
        $stmt->bind_param("sss", $data['name'], $data['message'], $color);
        return $stmt->execute() ? $this->db->getLastInsertId() : false;
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) as total FROM {$this->table}")->fetch_assoc()['total'];
    }
}
