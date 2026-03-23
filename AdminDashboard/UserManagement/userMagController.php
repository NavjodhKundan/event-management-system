<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file recives request from backend and sends this request to backend.
 * Once backend sends response it sends data back to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
include 'userMagModel.php';

class userMagController{
    
    private $db;
    private $usingModel;
    
    //connecting to database
    public function __construct() {
        $database = new databaseConnection();
        $this->db = $database->connect();
        $this->usingModel = new userMagModel($this->db);
    }
    
    //method to get all users in database
    public function getAllUsers($adminID) {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        return $this->usingModel->getAllUsers($adminID,$search,$status);
    }
    
    //method to block user
    public function blockUser($regID){
        $result = $this->usingModel->blockUser($regID);
        if ($result) {
            header("Location: userMagView.php");
            exit();
        } else {
            header("Location: userMagView.php");
            exit();
        }
    }
}

//using switch statement for directing request method for correct method.
$controller = new userMagController();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_GET['action'])){
        switch ($_GET['action']){
            case 'blockUser':
                $controller->blockUser($_GET['id']);
                break;
            default:
                header("Location: accountSettingView.php");
                exit();
        }
    } else {
        header("Location: eventMagView.php");
        exit();
    }
}