<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file takes data from controller and process it using database.
 * Once the data is processed it sends response back to controller with results.
 */

class User {
    
    private $connection;
    private $table = 'users';
    public $name;
    public $email;
    public $password;
    public $roleID;
    
    public function __construct($db) {
        $this->connection = $db;
    }
    
    //logic to register user into database
    public function register() {
        $query = "INSERT INTO " . $this->table . " (name, email, password, roleID) "
                . "VALUES (:name, :email, :password, :roleID)";
        $stmt = $this->connection->prepare($query);
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':roleID', $this->roleID);
        
        if($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
    //logic for user to be found on database
    public function login() {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email AND roleID = :roleID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':roleID', $this->roleID);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($stmt->rowCount() > 0){
            if(password_verify($this->password, $user['password'])){
                return $user;
            }
        }
        return false;
    }
    
    //logic to check if email already there in database for new users to sign up
    public function emailExists() {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email AND roleID = :roleID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':roleID', $this->roleID);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
    //selects all the value stored in database and returns the reault to comtroller.
    public function roles() {
        $roles = [];
        $query = "SELECT * FROM role";
        $stmt = $this->connection->prepare($query);
        if ($stmt->execute()) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $roles[] = $row;
            }
        }
        return $roles;
    }
}