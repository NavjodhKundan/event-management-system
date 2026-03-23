<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * this file connects to database and get user name and profile photo name from database.
 */

require_once '../../DataBase/databaseConnection.php';

class headAndSideBackend{
    
    private $connection;
    private $tableName = "images";
    
    //connecting to database
    public function __construct() {
        $db = new databaseConnection();
        $this->connection = $db->connect();
    }
    
    //method to get user name
    public function getUserName($userID) {
        $query = "SELECT name FROM users WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":userID", $userID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //method to get user image name
    public function getUserPhoto($userID) {
        $query = "SELECT imageLocation FROM {$this->tableName} WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":userID", $userID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}