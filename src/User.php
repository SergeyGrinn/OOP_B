<?php


class User{
    private $id;
    protected $name;
    private $email;
    private $password;

    public function __construct($id, $name, $email, $password){
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format");
        }

        if (strlen($password) < 6){
            throw new InvalidArgumentException("Password must be at least 6 characters long");
        }

        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }
    public function getLabel(){
        return "#" . $this->id . " " . $this->name . "<" . $this->email . ">"; 
    }

    public function verifyPassword($password){
        return password_verify($password, $this->password);
    }

    public function getRole(){
        return "User";
    }

    public function getEmail(): string {
        return $this->email;
    }
}