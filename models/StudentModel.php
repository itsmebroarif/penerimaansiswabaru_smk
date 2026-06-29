<?php
/**
 * StudentModel - Handles database interactions for students, majors, scores, and statistics.
 */
class StudentModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Generate unique registration number
     */
    public function generateRegistrationNumber() {
        $prefix = "REG-" . date("Ymd");
        // Count registrations today
        $query = "SELECT COUNT(*) as count FROM students WHERE registration_number LIKE :prefix";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':prefix' => $prefix . '%']);
        $row = $stmt->fetch();
        $nextNum = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        return $prefix . $nextNum;
    }

    /**
     * Check if a student already has filled the wizard/score
     */
    public function hasFilledWizard($student_id) {
        $query = "SELECT COUNT(*) as count FROM saw_scores WHERE student_id = :student_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':student_id' => $student_id]);
        $row = $stmt->fetch();
        return $row['count'] > 0;
    }

    /**
     * Create a new student profile
     */
    public function createStudent($name, $gender, $birth_date, $user_id = null, $reg_num = null) {
        if ($reg_num === null) {
            $reg_num = $this->generateRegistrationNumber();
        }

        $query = "INSERT INTO students (user_id, registration_number, name, gender, birth_date) 
                  VALUES (:user_id, :registration_number, :name, :gender, :birth_date)";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':user_id' => $user_id,
            ':registration_number' => $reg_num,
            ':name' => $name,
            ':gender' => $gender,
            ':birth_date' => $birth_date
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Save SAW scores and preferences
     */
    public function saveSawScores($student_id, $scores, $preferences, $recommended_major_id) {
        // Start transaction
        $this->db->beginTransaction();
        try {
            // Update recommended major on student
            $queryUpdate = "UPDATE students SET recommended_major_id = :major_id WHERE id = :student_id";
            $stmtUpdate = $this->db->prepare($queryUpdate);
            $stmtUpdate->execute([
                ':major_id' => $recommended_major_id,
                ':student_id' => $student_id
            ]);

            // Insert or Update saw_scores
            $queryScores = "INSERT INTO saw_scores (
                                student_id, c1_score, c2_score, c3_score, c4_score, c5_score, c6_score, c7_score, c8_score, 
                                rpl_preference, tkj_preference, dkv_preference, mm_preference
                            ) VALUES (
                                :student_id, :c1, :c2, :c3, :c4, :c5, :c6, :c7, :c8,
                                :rpl, :tkj, :dkv, :mm
                            ) ON DUPLICATE KEY UPDATE 
                                c1_score = :c1, c2_score = :c2, c3_score = :c3, c4_score = :c4, 
                                c5_score = :c5, c6_score = :c6, c7_score = :c7, c8_score = :c8,
                                rpl_preference = :rpl, tkj_preference = :tkj, dkv_preference = :dkv, mm_preference = :mm";

            $stmtScores = $this->db->prepare($queryScores);
            $stmtScores->execute([
                ':student_id' => $student_id,
                ':c1' => $scores['c1'],
                ':c2' => $scores['c2'],
                ':c3' => $scores['c3'],
                ':c4' => $scores['c4'],
                ':c5' => $scores['c5'],
                ':c6' => $scores['c6'],
                ':c7' => $scores['c7'],
                ':c8' => $scores['c8'],
                ':rpl' => $preferences['RPL'],
                ':tkj' => $preferences['TKJ'],
                ':dkv' => $preferences['DKV'],
                ':mm'  => $preferences['MM']
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Fetch student by user_id
     */
    public function getStudentByUserId($user_id) {
        $query = "SELECT s.*, m.name as recommended_major_name, m.code as recommended_major_code,
                         ss.c1_score, ss.c2_score, ss.c3_score, ss.c4_score, ss.c5_score, ss.c6_score, ss.c7_score, ss.c8_score,
                         ss.rpl_preference, ss.tkj_preference, ss.dkv_preference, ss.mm_preference
                  FROM students s
                  LEFT JOIN majors m ON s.recommended_major_id = m.id
                  LEFT JOIN saw_scores ss ON s.id = ss.student_id
                  WHERE s.user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetch();
    }

    /**
     * Fetch student by student ID
     */
    public function getStudentById($student_id) {
        $query = "SELECT s.*, m.name as recommended_major_name, m.code as recommended_major_code,
                         ss.c1_score, ss.c2_score, ss.c3_score, ss.c4_score, ss.c5_score, ss.c6_score, ss.c7_score, ss.c8_score,
                         ss.rpl_preference, ss.tkj_preference, ss.dkv_preference, ss.mm_preference
                  FROM students s
                  LEFT JOIN majors m ON s.recommended_major_id = m.id
                  LEFT JOIN saw_scores ss ON s.id = ss.student_id
                  WHERE s.id = :student_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':student_id' => $student_id]);
        return $stmt->fetch();
    }

    public function getAllStudents() {
        $query = "SELECT s.*, m.name as recommended_major_name, m.code as recommended_major_code,
                         ss.c1_score, ss.c2_score, ss.c3_score, ss.c4_score, ss.c5_score, ss.c6_score, ss.c7_score, ss.c8_score,
                         ss.rpl_preference, ss.tkj_preference, ss.dkv_preference, ss.mm_preference
                  FROM students s
                  LEFT JOIN majors m ON s.recommended_major_id = m.id
                  LEFT JOIN saw_scores ss ON s.id = ss.student_id
                  ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Fetch paged students (with scores and recommendation)
     */
    public function getStudentsPaged($limit, $offset) {
        $query = "SELECT s.*, m.name as recommended_major_name, m.code as recommended_major_code,
                         ss.c1_score, ss.c2_score, ss.c3_score, ss.c4_score, ss.c5_score, ss.c6_score, ss.c7_score, ss.c8_score,
                         ss.rpl_preference, ss.tkj_preference, ss.dkv_preference, ss.mm_preference
                  FROM students s
                  LEFT JOIN majors m ON s.recommended_major_id = m.id
                  LEFT JOIN saw_scores ss ON s.id = ss.student_id
                  ORDER BY s.id DESC
                  LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Fetch all majors
     */
    public function getAllMajors() {
        $query = "SELECT * FROM majors ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Fetch major details by Code (e.g. RPL)
     */
    public function getMajorByCode($code) {
        $query = "SELECT * FROM majors WHERE code = :code";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':code' => $code]);
        return $stmt->fetch();
    }

    /**
     * Get dashboard summary statistics
     */
    public function getStatsOverview() {
        $stats = [];
        
        // Total Students
        $query = "SELECT COUNT(*) as count FROM students";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_students'] = $stmt->fetch()['count'];

        // Male Students
        $query = "SELECT COUNT(*) as count FROM students WHERE gender = 'Laki-laki'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['male_students'] = $stmt->fetch()['count'];

        // Female Students
        $query = "SELECT COUNT(*) as count FROM students WHERE gender = 'Perempuan'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['female_students'] = $stmt->fetch()['count'];

        // Total Majors
        $query = "SELECT COUNT(*) as count FROM majors";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_majors'] = $stmt->fetch()['count'];

        return $stats;
    }

    /**
     * Get recommended majors distribution (Group By)
     */
    public function getMajorDistribution() {
        // Fetch all majors to ensure we show 0 counts too
        $majors = $this->getAllMajors();
        $distribution = [];
        foreach ($majors as $m) {
            $distribution[$m['code']] = [
                'name' => $m['name'],
                'code' => $m['code'],
                'count' => 0
            ];
        }

        $query = "SELECT m.code, COUNT(s.id) as count 
                  FROM students s 
                  JOIN majors m ON s.recommended_major_id = m.id 
                  GROUP BY s.recommended_major_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();

        foreach ($results as $res) {
            if (isset($distribution[$res['code']])) {
                $distribution[$res['code']]['count'] = (int)$res['count'];
            }
        }

        return array_values($distribution);
    }
}
