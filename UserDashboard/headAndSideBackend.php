<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * this file connects to database and get user name and profile photo name from database.
 */

require_once '../../DataBase/databaseConnection.php';

class headAndSideBackend{
    
    private $connection;
    private $tableName = "images";
    
    public function __construct() {
        $db = new databaseConnection();
        $this->connection = $db->connect();
    }
    
    //this method gets user name from database using userID
    public function getUserName($userID) {
        $query = "SELECT name FROM users WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":userID", $userID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //this method gets profile photo name from database using userID
    public function getUserPhoto($userID) {
        $query = "SELECT imageLocation FROM {$this->tableName} WHERE userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":userID", $userID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}