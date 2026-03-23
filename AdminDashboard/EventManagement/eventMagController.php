<?php

/*
 * Author@ Navjodh Singh Kundan, T0073171
 * This recives request from frontend and sends that request to backend. 
 * Once backend send the response then data is send back to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
include 'eventMagModel.php';

class eventMagController{
    
    private $db;
    private $usingModel;
    
    //connecting to database
    public function __construct() {
        $database = new databaseConnection();
        $this->db = $database->connect();
        $this->usingModel = new eventMagModel($this->db);
    }
    
    //method to add new event
    public function addNewEvent() {
        $data = array("title"=>$_POST['title'], "category"=>$_POST['category'],
            "description"=>$_POST['description'], "date"=>$_POST['date'], "time"=>$_POST['time'],
            "location"=>$_POST['location']);
        
        $result = $this->usingModel->addNewEvent($data);
        if($result){
            header("Location: createNewEvent.php?success=added");
            exit();
        } else {
            header("Location: createNewEvent.php?unsuccess=added");
            exit();
        }
    }
    
    //method to get all event
    public function getAllEvents(){
        $search = $_GET['search'] ?? '';
        $result = $this->usingModel->getAllEvents($search);
        return $result;
    }
    
    //method to delete an existing event
    public function deleteEvent($eventID){
        $result = $this->usingModel->deleteEvent($eventID);
        if($result){
            header("Location: updateEvent.php?success=deleted");
            exit();
        } else {
            header("Location: updateEvent.php?unsuccess=deleted");
            exit();
        }
    }
    
    //method to get event info
    public function getEventInformation($eventID) {
        return $result = $this->usingModel->getEventInformation($eventID);
    }
    
    //method to update event
    public function updateEvent() {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $data = array("eventID"=>$_POST['eventID'], "title"=>$_POST['title'], "category"=>$_POST['category'],
                    "description"=>$_POST['description'], "date"=>$_POST['date'],
                "time"=>$_POST['time'], "location"=>$_POST['location']);
            $result = $this->usingModel->updateEventInfo($data);
            if($result){
                header("Location: editEvent.php?success=updated");
                exit();
            } else {
                header("Location: editEvent.php?unsuccess=updated");
                exit();
            }
        }
    }
    
    //method to get event image name
    public function getEventImage($eventID){
        $result = $this->usingModel->getEventImage($eventID);
        return $result;
    }
    
    //method to change event image
    public function changeEventPhoto($eventID) {
        if(isset($_FILES['profilePhoto']) && $_FILES['profilePhoto']['error'] === 0){            
            $file = $_FILES['profilePhoto'];
            $fileName = $eventID.$file['name'];
            $tmpLocation = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $this->checkUploadedImages($eventID, $fileExt, $fileSize);
            
            $uploadPath = __DIR__ . '/../../Images/eventImages/' . $fileName;
            move_uploaded_file($tmpLocation, $uploadPath);
            
            $oldImage = $this->getEventImage($eventID);
            if($oldImage){
                $name = $oldImage->fetch(PDO::FETCH_ASSOC);
                $oldImagePath = __DIR__ . '/../../Images/eventImages/' . $name['imageName'];
                $this->replaceOldImage($name, $oldImagePath, $eventID);
            }
            if($this->usingModel->changeEventImage($eventID, $fileName)){
                header("Location: editEvent.php?eventID=$eventID");
                exit();
            } else {
                header("Location: editEvent.php?eventID=$eventID&unsuccessful=error");
                exit();
            }
        } else {
            header("Location: editEvent.php?eventID=$eventID&noImage=error");
            exit();
        }
    }
    
    //method to replace old image
    public function replaceOldImage($oldImage, $oldImagePath, $eventID){
        if($oldImage != "defaultImage.jpg"){
            $this->usingModel->deleteOldImage($eventID);
            unlink($oldImagePath);
        }
    }
    
    //method to validate uploaded image
    public function checkUploadedImages($eventID, $fileExt, $fileSize){
        $allowedTypes = ['jpg','jpeg','png'];
        $maxSize = 2*1024*1024;
        if (!in_array($fileExt, $allowedTypes)) {
            header("Location: editEvent.php?eventID=$eventID&allowType=error");
            exit();
        }

        if ($fileSize > $maxSize) {
            header("Location: editEvent.php?eventID=$eventID&sizeIssue=error");
            exit();
        }
    }
}

//using switch statement for directing request method for correct method.
$controller = new eventMagController();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_GET['action'])){
        switch ($_GET['action']){
            case 'addEvent':
                $controller->addNewEvent();
                break;
            case 'deleteEvent':
                $controller->deleteEvent($_GET['id']);
                break;
            case 'updateEvent':
                $controller->updateEvent();
                break;
            case 'changeEventPhoto':
                $controller->changeEventPhoto($_GET['eventID']);
                break;
            default:
                header("Location: eventMagView.php");
                exit();
        }
    } else {
        header("Location: eventMagView.php");
        exit();
    }
}