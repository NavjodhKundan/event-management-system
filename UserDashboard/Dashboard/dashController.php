<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This recives request from frontend and asks data from backend.
 * Once data is recived it sends response back to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
include 'dashModel.php';

class dashController{
    
    private $database;
    private $usingModel;
    
    //connecting backend to database
    public function __construct() {
        $database = new databaseConnection();
        $this->database = $database->connect();
        $this->usingModel = new dashModel($this->database);
    }
    
    //method to get all registered user
    public function getRegistrationList($userID){
        $result = $this->usingModel->getRegistrationList($userID);
        return $result;
    }
    
    //method to get image name for selected event
    public function getImageName($eventID){
        $result = $this->usingModel->getImageName($eventID);
        return $result;
    }
    
    //method to get all event info
    public function getEventInfo($eventID) {
        return $this->usingModel->getEventInfo($eventID);
    }
    
    //method to cancle an event
    public function eventCancelation($eventID, $userID){
        $result = $this->usingModel->eventCancelation($eventID, $userID);
        if ($result) {
            header("Location: registrationView.php");
            exit();
        } else {
            header("Location: updateRegistration.php");
            exit();
        }
    }
}

//using switch statement for directing request method for correct method.
$controller = new dashController();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_GET['action'])){
        switch ($_GET['action']){
            case 'eventCancelation':
                $controller->eventCancelation($_POST['eventID'], $_POST['userID']);
                break;
            default:
                header("Location: registrationView.php");
                exit();
        }
    } else {
        header("Location: registrationView.php");
        exit();
    }
}