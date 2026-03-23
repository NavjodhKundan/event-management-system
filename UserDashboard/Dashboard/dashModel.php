<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file asts as a backend that connects to database and sends data to front end.
 */

class dashModel{
    
    private $connection;
    
    //connecting to database
    public function __construct($database) {
        $this->connection = $database;
    }
    
    //method to get all registered users
    public function getRegistrationList($userID){
        $query = "SELECT r.regID, e.eventID, e.title, e.eventDate, r.regDate, r.status "
                . "FROM registrations r "
                . "JOIN events e ON r.eventID = e.eventID "
                . "WHERE r.userID = :userID "
                . "ORDER BY e.eventDate ASC";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("userID", $userID);
        $stmt->execute();
        return $stmt;
    }
    
    //getting image name for selected event 
    public function getImageName($eventID) {
        $query = "Select imageName FROM eventImages WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //getting all info for a selected event
     public function getEventInfo($eventID) {
        $query = "Select * FROM events WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->execute();
        return $stmt;
    }
    
    //method to cancle an event
    public function eventCancelation($eventID, $userID){
        $query = "DELETE FROM registrations WHERE userID = :userID AND eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->bindParam("userID", $userID);
        return $stmt->execute();
    }
}