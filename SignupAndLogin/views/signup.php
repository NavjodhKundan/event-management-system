<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file takes data and sends forward to controller for verfication and register user.
 * Once verified and registered user is then asked to login.
 */

require_once '../controllers/UserController.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller = new UserController();
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    $result = $controller->registerUser($name, $email, $password, $role);
    
    if($result['status']){
        echo "<script>alert('" . $result['message'] . "'); window.location.href='LoginSignup.php';</script>";
    } else {
        echo "<script>alert('" . $result['message'] . "'); window.location.href='LoginSignup.php';</script>";
    }
}