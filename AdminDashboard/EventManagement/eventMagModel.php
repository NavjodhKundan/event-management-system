<?php

/*
 * Author@ Navjodh Simgh Kundan, T00731715
 * This is backend that connect to database
 */

class eventMagModel{
    
    private $connection;
    
    //connecting to database
    public function __construct($database){
        $this->connection = $database;
    }
    
    //adding new event to database
    public function addNewEvent($data) {
        session_start();
        $query = "INSERT INTO events (title, category, description, eventDate, location, createdBy, eventTime) "
                . "VALUES (:title, :category, :description, :date, :location, :userID, :time)";
        $stmt = $this->connection->prepare($query);
        
        $stmt->bindParam(":title", $data['title']);
        $stmt->bindParam(":category", $data['category']);
        $stmt->bindParam(":description", $data['description']);
        $stmt->bindParam(":date", $data['date']);
        $stmt->bindParam(":location", $data['location']);
        $stmt->bindParam(":userID", $_SESSION['userID']);
        $stmt->bindParam(":time", $data['time']);
        return $stmt->execute();
    }
    
    //method to get all event 
    public function getAllEvents($search){
        $query = "SELECT * FROM events WHERE createdBy = :userID";
        if(!empty($search)){
            $query .= " AND (eventID LIKE :search OR title LIKE :search OR "
                    . "category LIKE :search OR location LIKE :search)";
        }
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":userID", $_SESSION['userID']);
        if(!empty($search)){
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm);
        }
        $stmt->execute();
        return $stmt;
    }
    
    //method to delete event
    public function deleteEvent($eventID) {
        $query = "DELETE FROM events WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":eventID", $eventID);
        return $stmt->execute();
    }
    
    //method to get event info
    public function getEventInformation($eventID){
        $query = "SELECT * FROM events WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":eventID", $eventID);
        $stmt->execute();
        return $stmt;
    }
    
    //method to update event info
    public function updateEventInfo($data) {
        $query = "UPDATE events "
                . "SET title = :title, category = :category, description = :description, eventDate= :date, "
                . "eventTime = :time, location = :location WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":title", $data["title"]);
        $stmt->bindParam(":category", $data["category"]);
        $stmt->bindParam(":description", $data["description"]);
        $stmt->bindParam(":date", $data["date"]);
        $stmt->bindParam(":time", $data["time"]);
        $stmt->bindParam(":location", $data["location"]);
        $stmt->bindParam(":eventID", $data["eventID"]);
        $stmt->execute();
        return $stmt;
    }
    
    //method to get event image name
    public function getEventImage($eventID){
        $query = "SELECT * FROM eventimages WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":eventID", $eventID);
        $stmt->execute();
        return $stmt;
    }
    
    //method to change event image
    public function changeEventImage($eventID, $imageName) {
        if(!empty($imageName)){
            $query = "INSERT INTO eventImages (eventID,imageName) VALUES (:eventID, :imageName)";
            $stmt = $this->connection->prepare($query);
            $stmt->bindParam(":imageName", $imageName);
            $stmt->bindParam(":eventID", $eventID);
            return $stmt->execute();
        } else {
            return false;
        }
    }
    
    //method to delete old image
    public function deleteOldImage($eventID){
        $query = "DELETE FROM eventimages WHERE eventID = :eventID";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam("eventID", $eventID);
        return $stmt->execute();
    }
}