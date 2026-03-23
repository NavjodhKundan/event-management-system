<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file takes data from user and sends it to backend.
 * Once response is got back from backend, it then sends the response to frontend.
 */

require_once '../../DataBase/databaseConnection.php';
require_once '../models/User.php';

class UserController {
    private $db;
    private $user;
    private $roles = [];

    public function __construct() {
        $database = new databaseConnection();
        $this->db = $database->connect();
        $this->user = new User($this->db);
    }
    
    //this method recive user info and validates it.
    //Once validated it sends info to backend and displays message to user.
    public function registerUser($name, $email, $password, $role) {
        $this->user->name = $name;
        $this->user->email = $email;
        $this->user->password = $password;
        $this->roleID($role);
        
        if ($this->user->emailExists()) {
            return ['status' => false, 'message' => 'Email already registered!'];
        }
        
        if($this->user->register()){
            
            return ['status' => true, 'message' => 'Registration successfull! Login please.'];
        } else {
            return ['status' => false, 'message' => 'Registration failed! Try again.'];
        }
    }
    
    //This method takes user info and sends to backend to match user info.
    //Once matched user is loged in otherwise error message is displayed.
    public function loginUser($email, $password, $role) {
        
        session_start();
        
        $this->user->email = $email;
        $this->user->password = $password;
        $this->roleID($role);
        
        $result = $this->user->login();
        if($result) {
            $_SESSION['userID'] = $result['userID'];
            $_SESSION['roleID'] = $result['roleID'];
            return ['status' => true, 'user' => $result, 'message' => 'Login successful! Press OK to continue'];
        } else {
            return ['status' => false, 'message' => 'Invalid email or password!'];
        }
    }
    
    //method to set role ID
    public function roleID($role) {
        if($role == "admin"){
            return $this->user->roleID = 1;
        } else if ($role == "user") {
            return $this->user->roleID = 2;
        }
    }
    
    //method to get roles from database
    public function roles() {
        $this->roles = $this->user->roles();
        return $this->roles;
    }
}