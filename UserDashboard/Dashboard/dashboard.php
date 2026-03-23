<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This page displays all the links to different pages.
 */

session_start();

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

include '../sidebar.php';
include '../header.php';

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="dashboardContent">
        <div class="dashboardGrid">
            <a href="registrationView.php" class="dashboardBox">
                <h3>My Registrations</h3>
                <i class="fas fa-ticket-alt"></i>
            </a>
            
            <a href="../EventManagement/eventMagView.php" class="dashboardBox">
                <h3>View All Events</h3>
                <i class="fas fa-calendar-alt"></i>
            </a>
            
            <a href="../AccountSettings/accountSettingView.php" class="dashboardBox">
                <h3>My Account</h3>
                <i class="fas fa-user-cog"></i>
            </a>
            
            <a href="../../SignupAndLogin/views/Logout.php" class="dashboardBox">
                <h3>Log Out</h3>
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</main>