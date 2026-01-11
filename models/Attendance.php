<?php
/**
 * Attendance Model
 * HMJTKINFO
 */

class Attendance {
    private $db;
    private $table = 'attendance';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT a.*, m.name as member_name, m.nim, e.title as event_title FROM {$this->table} a LEFT JOIN members m ON a.member_id = m.id LEFT JOIN events e ON a.event_id = e.id WHERE a.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getByEvent($eventId) {
        $stmt = $this->db->prepare("SELECT a.*, m.name as member_name, m.nim, m.division, m.photo FROM {$this->table} a LEFT JOIN members m ON a.member_id = m.id WHERE a.event_id = ? ORDER BY m.name ASC");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getByMember($memberId) {
        $stmt = $this->db->prepare("SELECT a.*, e.title as event_title, e.event_date FROM {$this->table} a LEFT JOIN events e ON a.event_id = e.id WHERE a.member_id = ? ORDER BY e.event_date DESC");
        $stmt->bind_param("i", $memberId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function exists($eventId, $memberId) {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE event_id = ? AND member_id = ?");
        $stmt->bind_param("ii", $eventId, $memberId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function record($eventId, $memberId, $status, $notes = '') {
        $existing = $this->exists($eventId, $memberId);
        if ($existing) {
            return $this->updateStatus($existing['id'], $status, $notes);
        }
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (event_id, member_id, status, notes, check_in_time, created_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("iiss", $eventId, $memberId, $status, $notes);
        return $stmt->execute() ? $this->db->getLastInsertId() : false;
    }

    public function updateStatus($id, $status, $notes = '') {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = ?, notes = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssi", $status, $notes, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getEventStats($eventId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = 'tidak_hadir' THEN 1 ELSE 0 END) as tidak_hadir, SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin FROM {$this->table} WHERE event_id = ?");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getMemberStats($memberId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total_events, SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = 'tidak_hadir' THEN 1 ELSE 0 END) as tidak_hadir, SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin FROM {$this->table} WHERE member_id = ?");
        $stmt->bind_param("i", $memberId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getUnmarkedMembers($eventId) {
        $stmt = $this->db->prepare("SELECT m.* FROM members m WHERE m.status = 'active' AND m.id NOT IN (SELECT member_id FROM {$this->table} WHERE event_id = ?) ORDER BY m.name ASC");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get overall attendance rate percentage
     */
    public function getOverallRate() {
        $result = $this->db->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir
            FROM {$this->table}");
        $data = $result->fetch_assoc();
        
        if ($data['total'] == 0) return 0;
        return round(($data['hadir'] / $data['total']) * 100, 1);
    }

    /**
     * Get recent attendance records
     */
    public function getRecent($limit = 10) {
        $stmt = $this->db->prepare("SELECT a.*, m.name as member_name, m.nim, e.title as event_title 
            FROM {$this->table} a 
            LEFT JOIN members m ON a.member_id = m.id 
            LEFT JOIN events e ON a.event_id = e.id 
            ORDER BY a.created_at DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
