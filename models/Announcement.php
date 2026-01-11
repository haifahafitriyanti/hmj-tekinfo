<?php
/**
 * Announcement Model
 * HMJTKINFO
 */

class Announcement {
    private $db;
    private $table = 'announcements';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT a.*, u.name as author_name FROM {$this->table} a LEFT JOIN users u ON a.created_by = u.id WHERE a.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT a.*, u.name as author_name FROM {$this->table} a LEFT JOIN users u ON a.created_by = u.id ORDER BY a.is_pinned DESC, a.created_at DESC";
        if ($limit) $sql .= " LIMIT $offset, $limit";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getPublished($limit = 5) {
        $stmt = $this->db->prepare("SELECT a.*, u.name as author_name FROM {$this->table} a LEFT JOIN users u ON a.created_by = u.id WHERE a.status = 'published' ORDER BY a.is_pinned DESC, a.created_at DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (title, content, status, is_pinned, created_by, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $status = $data['status'] ?? 'published';
        $isPinned = $data['is_pinned'] ?? 0;
        $stmt->bind_param("sssii", $data['title'], $data['content'], $status, $isPinned, $data['created_by']);
        return $stmt->execute() ? $this->db->getLastInsertId() : false;
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET title = ?, content = ?, status = ?, is_pinned = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssii", $data['title'], $data['content'], $data['status'], $data['is_pinned'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) as total FROM {$this->table}")->fetch_assoc()['total'];
    }
}
