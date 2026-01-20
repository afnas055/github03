<?php
require_once 'Person.php';

// Student Class - Inheritance from Person
class Student extends Person {
    private $dateOfBirth;
    
    public function __construct($id = null, $name = null, $email = null, $phone = null, $dateOfBirth = null) {
        parent::__construct($id, $name, $email, $phone);
        $this->dateOfBirth = $dateOfBirth;
    }
    
    public function getDateOfBirth() {
        return $this->dateOfBirth;
    }
    
    public function setDateOfBirth($dateOfBirth) {
        $this->dateOfBirth = $dateOfBirth;
    }
    
    // Polymorphism - Implementing abstract methods
    public function save() {
        $name = $this->escape($this->getName());
        $email = $this->escape($this->getEmail());
        $phone = $this->escape($this->getPhone());
        $dob = $this->escape($this->dateOfBirth);
        
        $sql = "INSERT INTO students (student_name, email, phone, date_of_birth) 
                VALUES ('$name', '$email', '$phone', '$dob')";
        
        if ($this->query($sql)) {
            return mysqli_insert_id($this->getConnection());
        }
        return false;
    }
    
    public function update() {
        $id = $this->getId();
        $name = $this->escape($this->getName());
        $email = $this->escape($this->getEmail());
        $phone = $this->escape($this->getPhone());
        $dob = $this->escape($this->dateOfBirth);
        
        $sql = "UPDATE students SET 
                student_name = '$name', 
                email = '$email', 
                phone = '$phone', 
                date_of_birth = '$dob' 
                WHERE student_id = $id";
        
        return $this->query($sql);
    }
    
    public function delete() {
        $id = $this->getId();
        $sql = "DELETE FROM students WHERE student_id = $id";
        return $this->query($sql);
    }
    
    public static function getAll() {
        $db = new Student();
        $sql = "SELECT * FROM students ORDER BY student_name";
        $result = $db->query($sql);
        
        $students = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $students[] = $row;
        }
        return $students;
    }
    
    public static function getById($id) {
        $db = new Student();
        $id = $db->escape($id);
        $sql = "SELECT * FROM students WHERE student_id = $id";
        $result = $db->query($sql);
        return mysqli_fetch_assoc($result);
    }
    
    // Additional method to get enrolled courses
    public function getEnrolledCourses() {
        $id = $this->getId();
        $sql = "SELECT c.*, t.teacher_name, e.enrollment_date, e.status 
                FROM enrollments e
                JOIN courses c ON e.course_id = c.course_id
                JOIN teachers t ON c.teacher_id = t.teacher_id
                WHERE e.student_id = $id
                ORDER BY c.course_name";
        
        $result = $this->query($sql);
        $courses = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
        return $courses;
    }
}
?>