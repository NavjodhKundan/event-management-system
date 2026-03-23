<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This is front end to user
 */

session_start();

include '../sidebar.php';
include '../header.php';

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">

    <div class="dashboardContent">
        <div class="dashboardGrid">
            <a href="../EventManagement/eventMagView.php" class="dashboardBox">
                <h3>Manage Events</h3>
                <i class="fas fa-calendar-alt"></i>
            </a>

            <a href="../AccountSettings/accountSettingView.php" class="dashboardBox">
                <h3>My Account</h3>
                <i class="fas fa-user-cog"></i>
            </a>
            
            <a href="../UserManagement/userMagView.php" class="dashboardBox">
                <h3>Manage Users</h3>
                <i class="fa-solid fa-users"></i>
            </a>

            <a href="../../SignupAndLogin/views/Logout.php" class="dashboardBox">
                <h3>Log Out</h3>
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</main>