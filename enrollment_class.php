<?php
require_once 'config.php';

class Enrollment extends Database {
    private $enrollmentId;
    private $studentId;
    private $courseId;
    private $enrollmentDate;
    private $grade;
    private $status;
    
    public function __construct($enrollmentId = null, $studentId = null, $courseId = null, $enrollmentDate = null, $grade = null, $status = 'Active') {
        parent::__construct();
        $this->enrollmentId = $enrollmentId;
        $this->studentId = $studentId;
        $this->courseId = $courseId;
        $this->enrollmentDate = $enrollmentDate;
        $this->grade = $grade;
        $this->status = $status;
    }
    
    // Getters and Setters
    public function getEnrollmentId() {
        return $this->enrollmentId;
    }
    
    public function setEnrollmentId($enrollmentId) {
        $this->enrollmentId = $enrollmentId;
    }
    
    public function getStudentId() {
        return $this->studentId;
    }
    
    public function setStudentId($studentId) {
        $this->studentId = $studentId;
    }
    
    public function getCourseId() {
        return $this->courseId;
    }
    
    public function setCourseId($courseId) {
        $this->courseId = $courseId;
    }
    
    public function getEnrollmentDate() {
        return $this->enrollmentDate;
    }
    
    public function setEnrollmentDate($enrollmentDate) {
        $this->enrollmentDate = $enrollmentDate;
    }
    
    public function getGrade() {
        return $this->grade;
    }
    
    public function setGrade($grade) {
        $this->grade = $grade;
    }
    
    public function getStatus() {
        return $this->status;
    }
    
    public function setStatus($status) {
        $this->status = $status;
    }
    
    public function save() {
        $studentId = $this->escape($this->studentId);
        $courseId = $this->escape($this->courseId);
        $enrollmentDate = $this->escape($this->enrollmentDate);
        $status = $this->escape($this->status);
        
        $sql = "INSERT INTO enrollments (student_id, course_id, enrollment_date, status) 
                VALUES ($studentId, $courseId, '$enrollmentDate', '$status')";
        
        if ($this->query($sql)) {
            return mysqli_insert_id($this->getConnection());
        }
        return false;
    }
    
    public function update() {
        $id = $this->enrollmentId;
        $studentId = $this->escape($this->studentId);
        $courseId = $this->escape($this->courseId);
        $enrollmentDate = $this->escape($this->enrollmentDate);
        $grade = $this->escape($this->grade);
        $status = $this->escape($this->status);
        
        $sql = "UPDATE enrollments SET 
                student_id = $studentId, 
                course_id = $courseId, 
                enrollment_date = '$enrollmentDate', 
                grade = '$grade', 
                status = '$status' 
                WHERE enrollment_id = $id";
        
        return $this->query($sql);
    }
    
    public function delete() {
        $id = $this->enrollmentId;
        $sql = "DELETE FROM enrollments WHERE enrollment_id = $id";
        return $this->query($sql);
    }
    
    public static function getAll() {
        $db = new Enrollment();
        $sql = "SELECT e.*, s.student_name, c.course_name, c.course_code, t.teacher_name 
                FROM enrollments e
                JOIN students s ON e.student_id = s.student_id
                JOIN courses c ON e.course_id = c.course_id
                LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
                ORDER BY e.enrollment_date DESC";
        $result = $db->query($sql);
        
        $enrollments = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $enrollments[] = $row;
        }
        return $enrollments;
    }
    
    public static function getById($id) {
        $db = new Enrollment();
        $id = $db->escape($id);
        $sql = "SELECT e.*, s.student_name, c.course_name, c.course_code, t.teacher_name 
                FROM enrollments e
                JOIN students s ON e.student_id = s.student_id
                JOIN courses c ON e.course_id = c.course_id
                LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
                WHERE e.enrollment_id = $id";
        $result = $db->query($sql);
        return mysqli_fetch_assoc($result);
    }
    
    // Check if student is already enrolled in a course
    public static function isEnrolled($studentId, $courseId) {
        $db = new Enrollment();
        $studentId = $db->escape($studentId);
        $courseId = $db->escape($courseId);
        
        $sql = "SELECT COUNT(*) as count FROM enrollments 
                WHERE student_id = $studentId AND course_id = $courseId";
        $result = $db->query($sql);
        $row = mysqli_fetch_assoc($result);
        
        return $row['count'] > 0;
    }
}
?>