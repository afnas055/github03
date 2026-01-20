<?php
require_once 'config.php';

class Course extends Database {
    private $courseId;
    private $courseCode;
    private $courseName;
    private $credits;
    private $teacherId;
    
    public function __construct($courseId = null, $courseCode = null, $courseName = null, $credits = null, $teacherId = null) {
        parent::__construct();
        $this->courseId = $courseId;
        $this->courseCode = $courseCode;
        $this->courseName = $courseName;
        $this->credits = $credits;
        $this->teacherId = $teacherId;
    }
    
    // Getters and Setters
    public function getCourseId() {
        return $this->courseId;
    }
    
    public function setCourseId($courseId) {
        $this->courseId = $courseId;
    }
    
    public function getCourseCode() {
        return $this->courseCode;
    }
    
    public function setCourseCode($courseCode) {
        $this->courseCode = $courseCode;
    }
    
    public function getCourseName() {
        return $this->courseName;
    }
    
    public function setCourseName($courseName) {
        $this->courseName = $courseName;
    }
    
    public function getCredits() {
        return $this->credits;
    }
    
    public function setCredits($credits) {
        $this->credits = $credits;
    }
    
    public function getTeacherId() {
        return $this->teacherId;
    }
    
    public function setTeacherId($teacherId) {
        $this->teacherId = $teacherId;
    }
    
    public function save() {
        $code = $this->escape($this->courseCode);
        $name = $this->escape($this->courseName);
        $credits = $this->escape($this->credits);
        $teacherId = $this->escape($this->teacherId);
        
        $sql = "INSERT INTO courses (course_code, course_name, credits, teacher_id) 
                VALUES ('$code', '$name', $credits, $teacherId)";
        
        if ($this->query($sql)) {
            return mysqli_insert_id($this->getConnection());
        }
        return false;
    }
    
    public function update() {
        $id = $this->courseId;
        $code = $this->escape($this->courseCode);
        $name = $this->escape($this->courseName);
        $credits = $this->escape($this->credits);
        $teacherId = $this->escape($this->teacherId);
        
        $sql = "UPDATE courses SET 
                course_code = '$code', 
                course_name = '$name', 
                credits = $credits, 
                teacher_id = $teacherId 
                WHERE course_id = $id";
        
        return $this->query($sql);
    }
    
    public function delete() {
        $id = $this->courseId;
        $sql = "DELETE FROM courses WHERE course_id = $id";
        return $this->query($sql);
    }
    
    public static function getAll() {
        $db = new Course();
        $sql = "SELECT c.*, t.teacher_name 
                FROM courses c
                LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
                ORDER BY c.course_name";
        $result = $db->query($sql);
        
        $courses = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
        return $courses;
    }
    
    public static function getById($id) {
        $db = new Course();
        $id = $db->escape($id);
        $sql = "SELECT c.*, t.teacher_name 
                FROM courses c
                LEFT JOIN teachers t ON c.teacher_id = t.teacher_id
                WHERE c.course_id = $id";
        $result = $db->query($sql);
        return mysqli_fetch_assoc($result);
    }
    
    public function getEnrolledStudents() {
        $id = $this->courseId;
        $sql = "SELECT s.*, e.enrollment_date, e.status 
                FROM enrollments e
                JOIN students s ON e.student_id = s.student_id
                WHERE e.course_id = $id
                ORDER BY s.student_name";
        
        $result = $this->query($sql);
        $students = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $students[] = $row;
        }
        return $students;
    }
}
?>