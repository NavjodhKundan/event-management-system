<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This page recives request from frontend and sends this request to backend.
 * Ones pesponse is recived back from backend it sends data to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
include 'accountSettingModel.php';

class accountSettingController {
    
    private $db;
    private $settingModel;
    public $role;

    //connecting to database
    public function __construct() {
        $database = new databaseConnection();
        $this->db = $database->connect();
        $this->settingModel = new accountSettingModel($this->db);
    }
    
    //method to get user info
    public function getUserInformation(){
        $user = $this->settingModel->getUserById($_SESSION['userID']);
        $this->getRole($user);
        return $user;
    }
    
    //mrthod to get role of user
    private function getRole($user){
        if($user['roleID'] == 1){
            $this->role = "admin";
        } else {
            $this->role = "user";
        }
    }
    
    //method to update password
    public function updatePassword(){
        session_start();
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $newPassword = $_POST['newPassword'];
            $repeatPassword = $_POST['confirmPassword'];
            if ($newPassword == $repeatPassword){
                $result = $this->settingModel->updatePassword($newPassword, $_SESSION['userID']);
                if($result){
                    header("Location: accountSettingView.php?updated=password");
                    exit();
                } else {
                    header("Location: accountSettingView.php?error=password");
                    exit();
                }
            } else {
                header("Location: accountSettingView.php?error=password");
                exit();
            }
        }
    }
    
    //method to update user profile
    public function updateProfile() {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['userID'];
            $name = $_POST['fullName'];
            $email = $_POST['email'];
            $result = $this->settingModel->updateProfile($id, $name, $email);
            if($result){
                header("Location: accountSettingView.php?success=profile");
                exit();
            } else {
                header("Location: accountSettingView.php?failed=profile");
                exit();
            }
        }
    }
    
    //method get user image name
    public function getUserImage($id){
        $result = $this->settingModel->getUserImage($id);
        return $result;
    }
    
    //method to chenge user image
    public function changeUserPhoto(){
        session_start();
        if(isset($_FILES['profilePhoto']) && $_FILES['profilePhoto']['error'] === 0){            
            $file = $_FILES['profilePhoto'];
            $fileName = $file['name'];
            $tmpLocation = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $this->checkUploadedImages($fileExt, $fileSize);
            
            $uploadPath = __DIR__ . '/../../Images/userImages/' . $fileName;
            move_uploaded_file($tmpLocation, $uploadPath);
            
            
            $oldImage = $_SESSION['userImage'];
            $oldImagePath = __DIR__ . '/../../Images/userImages/' . $oldImage;
            $this->replaceOldImage($oldImage, $oldImagePath);
            
            if($this->settingModel->chengeUserPhoto($_SESSION['userID'], $fileName)){
                header("Location: accountSettingView.php");
                exit();
            } else {
                header("Location: accountSettingView.php?unsuccessful=error");
                exit();
            }
        } else {
            header("Location: accountSettingView.php?noImage=error");
            exit();
        }
    }
    
    //valadating uploaded photo
    public function checkUploadedImages($fileExt, $fileSize){
        $allowedTypes = ['jpg','jpeg','png'];
        $maxSize = 2*1024*1024;
        if (!in_array($fileExt, $allowedTypes)) {
            header("Location: accountSettingView.php?allowType=error");
            exit();
        }

        if ($fileSize > $maxSize) {
            header("Location: accountSettingView.php?sizeIssue=error");
            exit();
        }
    }
    
    //method to replace old image
    public function replaceOldImage($oldImage, $oldImagePath){
        if($oldImage != "defaultUserImage1234.png"){
                unlink($oldImagePath);
            }
    }
}

//using switch statement for directing request method for correct method.
$controller = new accountSettingController();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_GET['action'])){
        switch ($_GET['action']){
            case 'updatePassword':
                $controller->updatePassword();
                break;
            case 'updateProfile':
                $controller->updateProfile();
                break;
            case 'changeUserPhoto':
                $controller->changeUserPhoto();
                break;
            default:
                header("Location: accountSettingView.php");
                exit();
        }
    } else {
        header("Location: accountSettingView.php");
        exit();
    }
}