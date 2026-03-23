<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file takes inputs from user and matches the record with database.
 * If record is found user will be loged in otherwise error message will be shown.
 */

require_once '../controllers/UserController.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $controller = new UserController();
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    $result = $controller->loginUser($email, $password, $role);
    
    if ($result['status']) {
        if ($role == "admin") {
            echo "<script>alert('" . $result['message'] . "'); window.location.href='../../AdminDashboard/Dashboard/adminDashboardView.php';</script>";
        } elseif ($role == "user") {
            echo "<script>alert('" . $result['message'] . "'); window.location.href='../../UserDashboard/Dashboard/dashboard.php';</script>";
        }        
    } else {
        echo "<script>alert('" . $result['message'] . "'); window.location.href='LoginSignup.php';</script>";
    }
}

?>