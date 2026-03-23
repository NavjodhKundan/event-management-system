<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file recives request from controller.
 * Once request is recived then data is requested from databse and then that data is send back to controller.
 */

class eventMagModel{
    
    private $connection;
    
    public function __construct($database) {
        $this->connection = $database;
    }
    
    //method to get all events listed in database
    public function getAllEvents($search){
        $query = "SELECT * FROM events";
        if(!empty($search)){
            $query .= " WHERE (title LIKE :search OR category LIKE :search OR eventDate LIKE :search"
                    . " OR eventTime LIKE :search)";
        }
        $stmt = $this->connection->prepare($query);
        if(!empty($search)){
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm);
        }
        $stmt->execute();
        return $stmt;
    }
    
    //method to get image name for the given event
    public function getImageName($eventID) {
        $query = "Select imageName FROM eventImages WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    //method to get all info for given event using event ID
    public function getEventInfo($eventID) {
        $query = "Select * FROM events WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->execute();
        return $stmt;
    }
    
    //method for users to register for events
    public function registerForEvent($userID, $eventID) {
        $query = "Select regID FROM registrations WHERE eventID = :eventID AND userID = :userID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        $stmt->bindParam("userID", $userID);
        $stmt->execute();
        if($stmt->rowCount() == 0){
            $sql = "INSERT INTO registrations (userID, eventID, status) "
                    . "VALUES (:userID, :eventID, 'registered')";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindParam("eventID", $eventID);
            $stmt->bindParam("userID", $userID);
            return $stmt->execute();
        }else {
            return false;
        }
    }
    
    //method for filtering results
    public function filterResult($search, $filter){
        $query = "SELECT * FROM events WHERE";
        $params = [];
        
        if(!empty($search)){
            $query .= " (title LIKE :search OR location LIKE :search OR category LIKE :search)";
            $params[':searcch'] = "%$search%";
        }
        
        if(!empty($filter)){
            if($filter === "byDate"){
                $query .= " AND ORDER BY eventDate ASC";
            } elseif($filter === "byTime"){
                $query .= " AND ORDER BY eventTime ASC";
            }
        }
        
        $stmt = $this->connection->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }
}