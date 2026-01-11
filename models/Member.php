<?php
/**
 * Member Model
 * HMJTKINFO - Himpunan Mahasiswa Jurusan Teknik Informatika
 */

class Member {
    private $db;
    private $table = 'members';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find member by ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT m.*, u.email as user_email FROM {$this->table} m LEFT JOIN users u ON m.user_id = u.id WHERE m.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Find member by NIM
     */
    public function findByNim($nim) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE nim = ?");
        $stmt->bind_param("s", $nim);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Find member by user_id
     */
    public function findByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = ? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Get all members
     */
    public function getAll($limit = null, $offset = 0, $status = null) {
        $sql = "SELECT m.*, u.email as user_email FROM {$this->table} m LEFT JOIN users u ON m.user_id = u.id";
        
        if ($status) {
            $sql .= " WHERE m.status = '" . $this->db->escape($status) . "'";
        }
        
        $sql .= " ORDER BY m.name ASC";
        
        if ($limit) {
            $sql .= " LIMIT $offset, $limit";
        }
        
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get members by division
     */
    public function getByDivision($division) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE division = ? AND status = 'active' ORDER BY position ASC, name ASC");
        $stmt->bind_param("s", $division);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get division list
     */
    public function getDivisions() {
        $result = $this->db->query("SELECT DISTINCT division FROM {$this->table} WHERE division IS NOT NULL AND division != '' ORDER BY division ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Count members
     */
    public function count($status = null) {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($status) {
            $sql .= " WHERE status = '" . $this->db->escape($status) . "'";
        }
        $result = $this->db->query($sql);
        return $result->fetch_assoc()['total'];
    }

    /**
     * Create new member
     */
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, nim, name, phone, address, division, position, angkatan, photo, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        
        $userId = $data['user_id'] ?? null;
        $status = $data['status'] ?? 'active';
        
        $stmt->bind_param("isssssssss", 
            $userId,
            $data['nim'], 
            $data['name'], 
            $data['phone'],
            $data['address'],
            $data['division'],
            $data['position'],
            $data['angkatan'],
            $data['photo'],
            $status
        );
        
        if ($stmt->execute()) {
            return $this->db->getLastInsertId();
        }
        return false;
    }

    /**
     * Update member
     */
    public function update($id, $data) {
        $fields = [];
        $types = '';
        $values = [];

        $allowedFields = ['user_id', 'nim', 'name', 'phone', 'address', 'division', 'position', 'angkatan', 'photo', 'status'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                $types .= $key === 'user_id' ? 'i' : 's';
                $values[] = $value;
            }
        }

        if (empty($fields)) return false;

        $types .= 'i';
        $values[] = $id;

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute();
    }

    /**
     * Delete member
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Search members
     */
    public function search($keyword) {
        $keyword = "%$keyword%";
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE name LIKE ? OR nim LIKE ? OR division LIKE ? ORDER BY name ASC");
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get members with pagination
     */
    public function paginate($page = 1, $perPage = 10, $search = '', $status = '') {
        $offset = ($page - 1) * $perPage;
        
        $whereConditions = [];
        $params = [];
        $types = '';

        if ($search) {
            $searchTerm = "%$search%";
            $whereConditions[] = "(name LIKE ? OR nim LIKE ? OR division LIKE ?)";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
            $types .= 'sss';
        }

        if ($status) {
            $whereConditions[] = "status = ?";
            $params[] = $status;
            $types .= 's';
        }

        $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

        // Count total
        $countSql = "SELECT COUNT(*) as total FROM {$this->table} $whereClause";
        if (!empty($params)) {
            $countStmt = $this->db->prepare($countSql);
            $countStmt->bind_param($types, ...$params);
            $countStmt->execute();
            $totalResult = $countStmt->get_result();
        } else {
            $totalResult = $this->db->query($countSql);
        }
        $total = $totalResult->fetch_assoc()['total'];

        // Get data
        $sql = "SELECT * FROM {$this->table} $whereClause ORDER BY name ASC LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $perPage;
        $types .= 'ii';

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'total_pages' => ceil($total / $perPage)
        ];
    }

    /**
     * Get structure for organization chart
     */
    public function getStructure() {
        $result = $this->db->query("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY 
            CASE position 
                WHEN 'Ketua' THEN 1 
                WHEN 'Wakil Ketua' THEN 2 
                WHEN 'Sekretaris' THEN 3 
                WHEN 'Bendahara' THEN 4 
                WHEN 'Koordinator' THEN 5 
                ELSE 6 
            END, name ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Check if NIM exists
     */
    public function nimExists($nim, $excludeId = null) {
        $sql = "SELECT id FROM {$this->table} WHERE nim = ?";
        if ($excludeId) {
            $sql .= " AND id != ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("si", $nim, $excludeId);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("s", $nim);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}
