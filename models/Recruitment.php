<?php
class Recruitment {
    private $db;
    private $table = 'recruitments';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, name, nim, email, phone, division_choice_1, division_choice_2, reason, cv_file, stage, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'administrasi', NOW())");
        
        $userId = $data['user_id'] ?? null;
        
        $stmt->bind_param("issssssss", 
            $userId,
            $data['name'],
            $data['nim'],
            $data['email'],
            $data['phone'],
            $data['division_choice_1'],
            $data['division_choice_2'],
            $data['reason'],
            $data['cv_file']
        );
        
        if ($stmt->execute()) {
            return $this->db->getLastInsertId();
        }
        return false;
    }

    public function findByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateStage($id, $stage, $notes = null) {
        $sql = "UPDATE {$this->table} SET stage = ?";
        $params = [$stage];
        $types = "s";
        
        if ($notes !== null) {
            $sql .= ", notes = ?";
            $params[] = $notes;
            $types .= "s";
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        $types .= "i";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }
    
    public function updateScores($id, $eventScore, $interviewScore) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET event_score = ?, interview_score = ? WHERE id = ?");
        $stmt->bind_param("iii", $eventScore, $interviewScore, $id);
        return $stmt->execute();
    }

    public function getAll($stage = null) {
        $sql = "SELECT * FROM {$this->table}";
        if ($stage) {
            $sql .= " WHERE stage = '" . $this->db->escape($stage) . "'";
        }
        $sql .= " ORDER BY created_at DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getStats() {
        $result = $this->db->query("SELECT stage, COUNT(*) as count FROM {$this->table} GROUP BY stage");
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[$row['stage']] = $row['count'];
        }
        return $stats;
    }
}
