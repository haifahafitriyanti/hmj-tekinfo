<?php
/**
 * Event Model
 * HMJTKINFO - Himpunan Mahasiswa Jurusan Teknik Informatika
 */

class Event {
    private $db;
    private $table = 'events';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Find event by ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT e.*, u.name as created_by_name FROM {$this->table} e LEFT JOIN users u ON e.created_by = u.id WHERE e.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Get all events
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT e.*, u.name as created_by_name FROM {$this->table} e LEFT JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC";
        if ($limit) {
            $sql .= " LIMIT $offset, $limit";
        }
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get upcoming events
     */
    public function getUpcoming($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE event_date >= CURDATE() AND status = 'active' ORDER BY event_date ASC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get past events
     */
    public function getPast($limit = 10) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE event_date < CURDATE() ORDER BY event_date DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get events by month
     */
    public function getByMonth($year, $month) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE YEAR(event_date) = ? AND MONTH(event_date) = ? ORDER BY event_date ASC");
        $stmt->bind_param("ii", $year, $month);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Count events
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
     * Create new event
     */
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (title, description, event_date, start_time, end_time, location, category, image, status, max_participants, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        
        $status = $data['status'] ?? 'active';
        $maxParticipants = $data['max_participants'] ?? null;
        
        $stmt->bind_param("sssssssssii", 
            $data['title'], 
            $data['description'], 
            $data['event_date'],
            $data['start_time'],
            $data['end_time'],
            $data['location'],
            $data['category'],
            $data['image'],
            $status,
            $maxParticipants,
            $data['created_by']
        );
        
        if ($stmt->execute()) {
            return $this->db->getLastInsertId();
        }
        return false;
    }

    /**
     * Update event
     */
    public function update($id, $data) {
        $fields = [];
        $types = '';
        $values = [];

        $allowedFields = ['title', 'description', 'event_date', 'start_time', 'end_time', 'location', 'category', 'image', 'status', 'max_participants'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                $types .= $key === 'max_participants' ? 'i' : 's';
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
     * Delete event
     */
    public function delete($id) {
        // Also delete related attendance records
        $this->db->prepare("DELETE FROM attendance WHERE event_id = ?")->bind_param("i", $id);
        
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Search events
     */
    public function search($keyword) {
        $keyword = "%$keyword%";
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE title LIKE ? OR description LIKE ? OR location LIKE ? ORDER BY event_date DESC");
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get events with pagination
     */
    public function paginate($page = 1, $perPage = 10, $search = '', $status = '') {
        $offset = ($page - 1) * $perPage;
        
        $whereConditions = [];
        $params = [];
        $types = '';

        if ($search) {
            $searchTerm = "%$search%";
            $whereConditions[] = "(title LIKE ? OR description LIKE ? OR location LIKE ?)";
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
        $sql = "SELECT * FROM {$this->table} $whereClause ORDER BY event_date DESC LIMIT ?, ?";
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
     * Get event status based on date
     */
    public function getEventStatus($eventDate) {
        $today = date('Y-m-d');
        if ($eventDate > $today) {
            return 'upcoming';
        } elseif ($eventDate == $today) {
            return 'ongoing';
        } else {
            return 'completed';
        }
    }

    /**
     * Get attendance stats for event
     */
    public function getAttendanceStats($eventId) {
        $result = $this->db->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN status = 'tidak_hadir' THEN 1 ELSE 0 END) as tidak_hadir,
            SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin
            FROM attendance WHERE event_id = $eventId");
        return $result->fetch_assoc();
    }

    /**
     * Get categories
     */
    public function getCategories() {
        $result = $this->db->query("SELECT DISTINCT category FROM {$this->table} WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
