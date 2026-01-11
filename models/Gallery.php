<?php
/**
 * Gallery Model
 * HMJTKINFO
 */

class Gallery {
    private $db;
    private $table = 'gallery';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT g.*, e.title as event_title FROM {$this->table} g LEFT JOIN events e ON g.event_id = e.id ORDER BY g.created_at DESC";
        if ($limit) $sql .= " LIMIT $offset, $limit";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getByEvent($eventId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE event_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (event_id, image, caption, created_by, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("issi", $data['event_id'], $data['image'], $data['caption'], $data['created_by']);
        return $stmt->execute() ? $this->db->getLastInsertId() : false;
    }

    public function delete($id) {
        $gallery = $this->find($id);
        if ($gallery && $gallery['image']) {
            deleteFile($gallery['image'], 'uploads/gallery');
        }
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function count() {
        return $this->db->query("SELECT COUNT(*) as total FROM {$this->table}")->fetch_assoc()['total'];
    }
}
