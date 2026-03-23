<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file recive request from frontend and request backend for data 
 * once data is recived it send responce with data to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
include 'eventMagModel.php';

class eventMagController{
    
    private $database;
    private $usingModel;
    
    public function __construct() {
        $database = new databaseConnection();
        $this->database = $database->connect();
        $this->usingModel = new eventMagModel($this->database);
    }
    
    //method to get all events present in database
    public function getAllEvents(){
        $search = $_GET['search'] ?? '';
        $result = $this->usingModel->getAllEvents($search);
        return $result;
    }
    
    //method to get image name for the given event
    public function getImageName($eventID){
        $result = $this->usingModel->getImageName($eventID);
        return $result;
    }
    
    //method to get all info for given event using event ID
    public function getEventInfo($eventID) {
        return $this->usingModel->getEventInfo($eventID);
    }
    
    //method for users to register for events
    public function registerForEvent($userID, $eventID){
        $result = $this->usingModel->registerForEvent($userID, $eventID);
        if ($result) {
            header("Location: registerEvent.php?success=registred&&id=$eventID");
            exit();
        } else {
            header("Location: registerEvent.php?error=registred&&id=$eventID");
            exit();
        }
    }
    
    //method for filtering results
    public function filterResults($search, $filter) {
        $result = $this->usingModel->filterResult($search, $filter);
        return $result;
    }
}

//using if statement for matching request method for post method.
$controller = new eventMagController();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_GET['action'])){
        switch ($_GET['action']){
            case 'registerForEvent':
                $controller->registerForEvent($_GET['userID'], $_GET['eventID']);
                break;
            case 'filterResults':
                $controller->filterResults($_GET['search'], $_GET['filterByOrder']);
                break;
            default:
                header("Location: registerEvent.php");
                exit();
        }
    } else {
        header("Location: registerEvent.php");
        exit();
    }
}