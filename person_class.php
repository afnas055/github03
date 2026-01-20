<?php
require_once 'config.php';

// Abstract Base Class - Abstraction
abstract class Person extends Database {
    // Encapsulation - Private properties
    private $id;
    private $name;
    private $email;
    private $phone;
    
    // Constructor
    public function __construct($id = null, $name = null, $email = null, $phone = null) {
        parent::__construct();
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }
    
    // Encapsulation - Getters and Setters
    public function getId() {
        return $this->id;
    }
    
    public function setId($id) {
        $this->id = $id;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function setName($name) {
        $this->name = $name;
    }
    
    public function getEmail() {
        return $this->email;
    }
    
    public function setEmail($email) {
        $this->email = $email;
    }
    
    public function getPhone() {
        return $this->phone;
    }
    
    public function setPhone($phone) {
        $this->phone = $phone;
    }
    
    // Abstract methods - must be implemented by child classes (Polymorphism)
    abstract public function save();
    abstract public function update();
    abstract public function delete();
    abstract public static function getAll();
    abstract public static function getById($id);
}
?>