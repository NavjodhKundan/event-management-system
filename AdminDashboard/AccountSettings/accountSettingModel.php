<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This page is backend that connects to database
 */

class accountSettingModel {
    
    private $connection;
    private $tableName = "users";
    private $password;

    //connecting to database
    public function __construct($database) {
        $this->connection = $database;
    }
    
    //method to user info
    public function getUserById($id) {
        $query = "SELECT userID, name, email, roleID FROM $this->tableName WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userID', $id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($stmt->rowCount() > 0){
            return $user;
        }
        return false;
    }
    
    //updating password
    public function updatePassword($password, $id){
        $query = "UPDATE {$this->tableName} SET password = :password WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':userID', $id);
        $stmt->execute();
        return $stmt->rowCount()>0;
    }
    
    //method to update profile
    public function updateProfile($id, $name, $email){
        $query = "UPDATE {$this->tableName} SET name = :name, email = :email WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userID', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount()>0;
    }
    
    //getting user image name 
    public function getUserImage($userID) {
        $query = "SELECT imageLocation FROM images WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(':userID', $userID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //method to change user photo
    public function chengeUserPhoto($userID, $imageName) {
        if(!empty($imageName)){
            $query = "UPDATE images SET imageLocation = :imageName WHERE userID = :userID";
            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":imageName", $imageName);
            $stmt->bindParam("userID", $userID);
            return $stmt->execute();
        } else {
            return false;
        }
    }
}