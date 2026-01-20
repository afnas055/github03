<?php
require_once 'Person.php';

// Teacher Class - Inheritance from Person
class Teacher extends Person {
    private $specialization;
    
    public function __construct($id = null, $name = null, $email = null, $phone = null, $specialization = null) {
        parent::__construct($id, $name, $email, $phone);
        $this->specialization = $specialization;
    }
    
    public function getSpecialization() {
        return $this->specialization;
    }
    
    public function setSpecialization($specialization) {
        $this->specialization = $specialization;
    }
    
    // Polymorphism - Implementing abstract methods
    public function save() {
        $name = $this->escape($this->getName());
        $email = $this->escape($this->getEmail());
        $phone = $this->escape($this->getPhone());
        $spec = $this->escape($this->specialization);
        
        $sql = "INSERT INTO teachers (teacher_name, email, phone, specialization) 
                VALUES ('$name', '$email', '$phone', '$spec')";
        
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
        $spec = $this->escape($this->specialization);
        
        $sql = "UPDATE teachers SET 
                teacher_name = '$name', 
                email = '$email', 
                phone = '$phone', 
                specialization = '$spec' 
                WHERE teacher_id = $id";
        
        return $this->query($sql);
    }
    
    public function delete() {
        $id = $this->getId();
        $sql = "DELETE FROM teachers WHERE teacher_id = $id";
        return $this->query($sql);
    }
    
    public static function getAll() {
        $db = new Teacher();
        $sql = "SELECT * FROM teachers ORDER BY teacher_name";
        $result = $db->query($sql);
        
        $teachers = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $teachers[] = $row;
        }
        return $teachers;
    }
    
    public static function getById($id) {
        $db = new Teacher();
        $id = $db->escape($id);
        $sql = "SELECT * FROM teachers WHERE teacher_id = $id";
        $result = $db->query($sql);
        return mysqli_fetch_assoc($result);
    }
    
    // Additional method to get assigned courses
    public function getAssignedCourses() {
        $id = $this->getId();
        $sql = "SELECT * FROM courses WHERE teacher_id = $id ORDER BY course_name";
        
        $result = $this->query($sql);
        $courses = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $courses[] = $row;
        }
        return $courses;
    }
}
?>