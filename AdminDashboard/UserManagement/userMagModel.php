<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This page is backend that connects with database
 */

class userMagModel{
    
    private $connection;

    //connecting to database
    public function __construct($database) {
        $this->connection = $database;
    }
    
    //method to get all users
    public function getAllUsers($adminID, $search, $status) {
        $query = "SELECT "
                . "r.regID, u.name, e.title, r.status, r.regDate "
                . "FROM registrations r "
                . "JOIN users u ON r.userID = u.userID "
                . "JOIN events e ON r.eventID = e.eventID "
                . "WHERE e.createdBy = :adminID";
        
        if(!empty($search)){
            $query .= " AND (u.name LIKE :search OR e.title LIKE :search)";
        }
        if(!empty($status)){
            $query .= " AND r.status = :status";
        }
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":adminID", $adminID);
        if(!empty($search)){
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm);
        }
        if(!empty($status)){
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        return $stmt;
    }
    
    //method to block user
    public function blockUser($regID){
        $query = "UPDATE registrations SET status = 'blocked' WHERE regID = :regID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":regID", $regID);
        $stmt->execute();
        return $stmt;
    }
}